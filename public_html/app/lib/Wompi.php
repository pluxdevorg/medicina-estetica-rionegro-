<?php
/**
 * Integración con la pasarela de pagos Wompi (Bancolombia) — Web Checkout.
 * Documentación: https://docs.wompi.co/docs/colombia/widget-checkout-web/
 *
 * Flujo:
 *  1. El cliente confirma el pedido (o abre el enlace de pago que le envía el consultorio) → se
 *     redirige a checkout.wompi.co con una firma de integridad (SHA256) que impide alterar el
 *     monto y con fecha de vencimiento.
 *  2. Wompi devuelve al cliente a /pago/wompi/retorno/?id=TRANSACCION y consultamos la transacción
 *     a la API de Wompi con la llave privada (nunca se confía en lo que diga la URL).
 *  3. Además Wompi notifica a /pago/wompi/eventos/ (webhook) con una firma (checksum) que
 *     verificamos con el secreto de eventos.
 *  4. app/cron.php vuelve a consultar los pagos que quedaron pendientes.
 *
 * Cada transacción queda en payment_transactions y cada notificación en payment_events.
 */
final class Wompi
{
    /** Credencial => [variable de entorno, ajuste del panel (respaldo) o null, nombre, prefijo sin ambiente]. */
    private const KEYS = [
        'public'    => ['WOMPI_PUBLIC_KEY', 'wompi_public_key', 'llave pública', 'pub_%s_'],
        'private'   => ['WOMPI_PRIVATE_KEY', null, 'llave privada', 'prv_%s_'],
        'integrity' => ['WOMPI_INTEGRITY_SECRET', 'wompi_integrity_secret', 'secreto de integridad', '%s_integrity_'],
        'events'    => ['WOMPI_EVENTS_SECRET', 'wompi_events_secret', 'secreto de eventos', '%s_events_'],
    ];

    public const STATUSES = [
        'PENDING'  => 'Pendiente',
        'APPROVED' => 'Aprobada',
        'DECLINED' => 'Rechazada',
        'VOIDED'   => 'Anulada',
        'ERROR'    => 'Error',
    ];

    /** Situaciones que una persona debe revisar en el panel de Wompi. */
    public const ISSUES = [
        'monto'     => 'El valor no coincide con el pedido',
        'duplicado' => 'Posible doble cobro',
        'anulado'   => 'Pago anulado después de aprobado',
    ];

    /** Credencial: primero la variable de entorno y, si no existe, la guardada en Ajustes. */
    private static function key(string $which): string
    {
        [$env, $setting] = self::KEYS[$which];
        $value = Env::get($env);
        return $value !== '' ? $value : ($setting ? trim((string) setting($setting)) : '');
    }

    /** ¿Este campo de Ajustes está definido como variable de entorno? (el panel lo muestra bloqueado) */
    public static function envName(string $setting): ?string
    {
        foreach (self::KEYS as [$env, $key]) {
            if ($key === $setting && Env::get($env) !== '') {
                return $env;
            }
        }
        return null;
    }

    public static function enabled(): bool
    {
        return setting('wompi_enabled', '0') === '1' && !self::problems();
    }

    /** Credenciales que faltan. */
    public static function missingKeys(): array
    {
        $missing = [];
        foreach (self::KEYS as $which => [, , $label]) {
            if (self::key($which) === '') {
                $missing[] = $label;
            }
        }
        return $missing;
    }

    /** Motivos por los que no se puede cobrar en línea (vacío = todo en orden). Nunca incluye los valores. */
    public static function problems(): array
    {
        $problems = [];
        if ($missing = self::missingKeys()) {
            $problems[] = 'falta: ' . implode(', ', $missing);
        }
        $envs = [];
        foreach (self::KEYS as $which => [, , $label, $prefix]) {
            $value = self::key($which);
            if ($value === '') {
                continue;
            }
            if (str_starts_with($value, sprintf($prefix, 'test'))) {
                $envs['test'] = true;
            } elseif (str_starts_with($value, sprintf($prefix, 'prod'))) {
                $envs['prod'] = true;
            } else {
                $problems[] = 'el valor de la ' . $label . ' no empieza por ' . sprintf($prefix, 'test') . ' ni ' . sprintf($prefix, 'prod');
            }
        }
        if (count($envs) > 1) {
            $problems[] = 'hay credenciales de pruebas mezcladas con las de producción';
        }
        return $problems;
    }

    public static function isSandbox(): bool
    {
        return str_starts_with(self::key('public'), 'pub_test_');
    }

    public static function environment(): string
    {
        return self::isSandbox() ? 'test' : 'prod';
    }

    private static function apiBase(): string
    {
        // Solo para pruebas automáticas en local (exige 'debug' => true): servidor que imita a Wompi
        if (config('debug') && ($mock = (string) config('wompi_api_base', '')) !== '') {
            return $mock;
        }
        return self::isSandbox() ? 'https://sandbox.wompi.co/v1' : 'https://production.wompi.co/v1';
    }

    /** Teléfono solo con dígitos y sin el indicativo 57 si ya venía incluido. */
    private static function phoneDigits(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 12 && str_starts_with($digits, '57')) {
            $digits = substr($digits, 2);
        }
        return $digits;
    }

    public static function amountInCents(float $amount): int
    {
        return (int) round($amount * 100);
    }

    public static function checkoutUrl(array $order): string
    {
        $amount = self::amountInCents((float) $order['total']);
        $reference = $order['payment_reference'];
        // El vencimiento también va firmado. Orden: referencia, monto, moneda, vencimiento y secreto.
        $expires = gmdate('Y-m-d\TH:i:s.000\Z', strtotime((string) $order['pay_expires_at']));
        $signature = hash('sha256', $reference . $amount . 'COP' . $expires . self::key('integrity'));

        $params = [
            'public-key'                  => self::key('public'),
            'currency'                    => 'COP',
            'amount-in-cents'             => $amount,
            'reference'                   => $reference,
            'signature:integrity'         => $signature,
            'redirect-url'                => absolute_url('/pago/wompi/retorno/'),
            'expiration-time'             => $expires,
            'customer-data:email'         => $order['customer_email'],
            'customer-data:full-name'     => $order['customer_name'],
        ];
        // Datos para precargar: solo los que se conocen con certeza. Lo demás lo escribe el cliente en Wompi.
        $phone = self::phoneDigits((string) $order['customer_phone']);
        if (preg_match('/^3\d{9}$/', $phone)) {
            $params['customer-data:phone-number'] = $phone;
            $params['customer-data:phone-number-prefix'] = '+57';
        }
        // La tienda no pregunta el tipo de documento: solo se asume cédula en la versión en español
        $document = preg_replace('/[.\s]+/', '', (string) $order['customer_document']);
        if (($order['lang'] ?? 'es') === 'es' && preg_match('/^\d{6,10}$/', $document)) {
            $params['customer-data:legal-id'] = $document;
            $params['customer-data:legal-id-type'] = 'CC';
        }
        if ($order['delivery_method'] === 'envio' && !empty($order['address']) && !empty($order['city']) && !empty($order['department'])) {
            $params['shipping-address:address-line-1'] = $order['address'];
            $params['shipping-address:country'] = 'CO';
            $params['shipping-address:city'] = $order['city'];
            $params['shipping-address:region'] = $order['department'];
            $params['shipping-address:phone-number'] = self::phoneDigits((string) $order['customer_phone']);
        }
        return 'https://checkout.wompi.co/p/?' . http_build_query($params);
    }

    /** Consulta una transacción por su ID. null = no existe o no se pudo consultar. */
    public static function fetchTransaction(string $id, int $timeout = 12): ?array
    {
        if (!preg_match('/^[A-Za-z0-9_-]{5,80}$/', $id)) {
            return null;
        }
        $data = self::apiGet('/transactions/' . rawurlencode($id), $timeout);
        if (!is_array($data) || !isset($data['id'], $data['status']) || (string) $data['id'] !== $id) {
            return null;
        }
        return self::isOurs($data, $timeout) ? $data : null;
    }

    /**
     * ¿El dinero entró a NUESTRO comercio? El ID llega en la URL de regreso y lo puede escribir cualquiera: sin esto,
     * alguien con su propia cuenta de Wompi podría pagarse a sí mismo con la referencia de un pedido y darlo por pagado.
     */
    private static function isOurs(array $tx, int $timeout): bool
    {
        $merchant = is_array($tx['merchant'] ?? null) ? $tx['merchant'] : [];
        foreach (['public_key', 'id'] as $field) {
            if (is_string($merchant[$field] ?? null) && str_starts_with($merchant[$field], 'pub_')) {
                $ours = hash_equals(self::key('public'), $merchant[$field]);
                if (!$ours) {
                    log_error('Wompi: transacción de OTRO comercio rechazada', ['tx' => $tx['id'], 'reference' => mb_substr((string) ($tx['reference'] ?? ''), 0, 80)]);
                }
                return $ours;
            }
        }
        // Sin el dato del comercio: se busca entre las transacciones que Wompi lista para nuestra llave privada
        foreach (self::findByReference((string) ($tx['reference'] ?? ''), $timeout) ?? [] as $own) {
            if (($own['id'] ?? null) === $tx['id']) {
                return true;
            }
        }
        log_error('Wompi: no se pudo confirmar a qué comercio pertenece la transacción; se espera la notificación firmada', ['tx' => $tx['id']]);
        return false;
    }

    /**
     * Transacciones de una referencia. null = no se pudo consultar; [] = Wompi confirma que no hay.
     * Este filtro responde con autenticación, pero no está en la guía pública de Wompi: por eso solo
     * complementa al webhook y un fallo nunca se interpreta como "no pagó".
     */
    public static function findByReference(string $reference, int $timeout = 8): ?array
    {
        if ($reference === '') {
            return [];
        }
        $data = self::apiGet('/transactions?' . http_build_query(['reference' => $reference]), $timeout);
        if (!is_array($data) || !array_is_list($data)) {
            return null;
        }
        return array_values(array_filter($data, fn ($tx) => is_array($tx) && ($tx['reference'] ?? null) === $reference));
    }

    /**
     * Pregunta a Wompi por los pagos de un pedido y aplica lo que responda.
     * @return ?bool true = se encontró alguna transacción; false = no hay ninguna; null = no se pudo consultar
     */
    public static function syncOrder(array $order, int $timeout = 8): ?bool
    {
        $found = false;
        foreach (self::transactions((int) $order['id']) as $row) {
            if ($row['status'] !== 'PENDING' || $row['environment'] !== self::environment()) {
                continue;
            }
            $tx = self::fetchTransaction($row['transaction_id'], $timeout);
            if (!$tx) {
                return null;
            }
            self::applyTransaction($tx, 'consulta');
            $found = true;
        }
        $list = self::findByReference((string) $order['payment_reference'], $timeout);
        foreach ($list ?? [] as $tx) {
            self::applyTransaction($tx, 'consulta');
            $found = true;
        }
        return $found ? true : ($list === null ? null : false);
    }

    /** Vuelve a consultar los pagos sin resolver (tarea programada). Se detiene si Wompi no responde. */
    public static function reconcile(int $limit = 25): array
    {
        $stats = ['revisados' => 0, 'resueltos' => 0, 'error' => false];
        if (!self::enabled()) {
            return $stats;
        }
        $orders = db()->fetchAll(
            "SELECT DISTINCT o.* FROM orders o JOIN payment_transactions t ON t.order_id = o.id
             WHERE t.status = 'PENDING' AND t.environment = ? AND (t.checked_at IS NULL OR t.checked_at < ?)
             ORDER BY o.id DESC LIMIT " . $limit,
            [self::environment(), date('Y-m-d H:i:s', time() - 120)]
        );
        // Pagos iniciados de los que no llegó ninguna noticia (falló el webhook y el cliente no volvió)
        $silent = db()->fetchAll(
            "SELECT o.* FROM orders o
             WHERE o.payment_status = 'pendiente' AND o.status <> 'cancelado' AND o.pay_expires_at IS NOT NULL
               AND o.updated_at < ? AND o.updated_at > ?
               AND NOT EXISTS (SELECT 1 FROM payment_transactions t WHERE t.order_id = o.id AND t.reference = o.payment_reference)
             ORDER BY o.updated_at DESC LIMIT " . $limit,
            [date('Y-m-d H:i:s', time() - 600), date('Y-m-d H:i:s', time() - 3 * 86400)]
        );
        foreach (array_merge($orders, $silent) as $order) {
            $stats['revisados']++;
            $result = self::syncOrder($order);
            if ($result === null) {
                $stats['error'] = true;
                break;
            }
            $after = db()->fetchColumn('SELECT payment_status FROM orders WHERE id = ?', [(int) $order['id']]);
            $stats['resueltos'] += $after !== $order['payment_status'] ? 1 : 0;
        }
        return $stats;
    }

    /** Intentos de pago de un pedido, del más reciente al más antiguo. */
    public static function transactions(int $orderId): array
    {
        return db()->fetchAll('SELECT * FROM payment_transactions WHERE order_id = ? ORDER BY created_at DESC, id DESC', [$orderId]);
    }

    public static function hasPending(int $orderId): bool
    {
        return (bool) db()->fetchColumn("SELECT COUNT(*) FROM payment_transactions WHERE order_id = ? AND status = 'PENDING'", [$orderId]);
    }

    /** Verifica la firma de un evento enviado por Wompi al webhook. */
    public static function verifyEvent(array $event): bool
    {
        $secret = self::key('events');
        $props = $event['signature']['properties'] ?? null;
        $checksum = $event['signature']['checksum'] ?? null;
        if ($secret === '' || !is_array($props) || !is_string($checksum) || !is_scalar($event['timestamp'] ?? null) || !is_array($event['data'] ?? null)
            || array_filter($props, fn ($p) => !is_string($p))) {
            return false;
        }
        $concat = '';
        foreach ($props as $path) {
            $value = $event['data'] ?? [];
            foreach (explode('.', (string) $path) as $segment) {
                $value = is_array($value) ? ($value[$segment] ?? '') : '';
            }
            $concat .= is_scalar($value) ? (string) $value : '';
        }
        $expected = hash('sha256', $concat . $event['timestamp'] . $secret);
        return hash_equals(strtolower($expected), strtolower($checksum));
    }

    /**
     * Procesa una notificación con firma ya verificada. Cada una se registra una sola vez: si Wompi la
     * repite no se vuelve a aplicar, salvo que el intento anterior haya fallado a mitad de camino.
     * Devuelve qué se hizo. Si lanza una excepción, la ruta responde 500 y Wompi la reintenta.
     */
    public static function handleEvent(array $payload): string
    {
        $sent = is_array($payload['data']['transaction'] ?? null) ? $payload['data']['transaction'] : [];
        $txId = mb_substr((string) ($sent['id'] ?? ''), 0, 80);
        $fingerprint = hash('sha256', strtolower((string) $payload['signature']['checksum']));
        try {
            db()->insert('payment_events', [
                'fingerprint' => $fingerprint,
                'event' => mb_substr((string) ($payload['event'] ?? ''), 0, 60),
                'environment' => mb_substr(strtolower((string) ($payload['environment'] ?? '')), 0, 10),
                'transaction_id' => $txId !== '' ? $txId : null,
                'status' => mb_substr((string) ($sent['status'] ?? ''), 0, 20) ?: null,
                'received_at' => now(),
            ]);
        } catch (PDOException $e) {
            if ((string) $e->getCode() !== '23000') {
                throw $e;
            }
            db()->query('UPDATE payment_events SET attempts = attempts + 1 WHERE fingerprint = ?', [$fingerprint]);
            if (db()->fetchColumn('SELECT processed_at FROM payment_events WHERE fingerprint = ?', [$fingerprint])) {
                return 'repetido';
            }
        }

        if (isset($payload['environment']) && (strtolower((string) $payload['environment']) === 'test') !== self::isSandbox()) {
            // Pruebas y producción nunca se mezclan. Se responde 200 para que Wompi no reintente.
            $result = 'otro_ambiente';
            log_error('Wompi: evento de otro ambiente ignorado', ['environment' => $payload['environment']]);
        } elseif (($payload['event'] ?? '') !== 'transaction.updated' || $txId === '') {
            $result = 'ignorado';
        } else {
            // La API es la fuente oficial; si no responde, se usan los datos firmados del evento
            $tx = self::fetchTransaction($txId) ?? $sent;
            $result = self::applyTransaction($tx, 'webhook') ? 'aplicado' : 'sin_pedido';
        }
        db()->update('payment_events', ['result' => $result, 'processed_at' => now()], 'fingerprint = :f', ['f' => $fingerprint]);
        return $result;
    }

    /** Pedido al que pertenece una referencia, incluidas las de intentos anteriores. */
    private static function orderFor(string $reference): ?array
    {
        $order = db()->fetch('SELECT * FROM orders WHERE payment_reference = ?', [$reference]);
        if (!$order && preg_match('/^(NE-\d+)-[A-F0-9]{5}$/', $reference, $m)) {
            $order = db()->fetch('SELECT * FROM orders WHERE order_number = ?', [$m[1]]);
        }
        return $order;
    }

    /**
     * Registra una transacción de Wompi y actualiza el pedido correspondiente. Se puede llamar las veces
     * que sea necesario con los mismos datos: el resultado es siempre el mismo.
     * Solo cambia el pedido si la referencia, el monto y la moneda coinciden.
     */
    public static function applyTransaction(array $tx, string $source = 'consulta'): ?array
    {
        $reference = (string) ($tx['reference'] ?? '');
        $txId = (string) ($tx['id'] ?? '');
        $status = strtoupper((string) ($tx['status'] ?? ''));
        $order = self::orderFor($reference);
        if (!$order) {
            log_error('Wompi: referencia desconocida', ['reference' => mb_substr($reference, 0, 80)]);
            return null;
        }
        if ($txId === '' || strlen($txId) > 80 || !isset(self::STATUSES[$status])) {
            log_error('Wompi: transacción sin ID o con estado desconocido', ['order' => $order['order_number'], 'status' => $status]);
            return $order;
        }
        $status = self::record($order, $tx, $status, $source);
        $fresh = fn () => db()->fetch('SELECT * FROM orders WHERE id = ?', [(int) $order['id']]);
        if ($status === null) {
            return $fresh(); // Noticia atrasada: ya se conocía un estado posterior
        }

        if ((int) ($tx['amount_in_cents'] ?? 0) !== self::amountInCents((float) $order['total']) || ($tx['currency'] ?? '') !== 'COP') {
            self::flag($order, $txId, 'monto', 'Wompi reportó la transacción ' . $txId . ' por un valor o moneda que no coincide con el pedido: no se aplicó, revisar');
            return $fresh();
        }

        $order = $fresh();
        $sameTx = $txId === (string) $order['payment_transaction_id'];
        if (in_array($order['payment_status'], ['aprobado', 'reembolsado'], true)) {
            // Un pago ya aprobado o reembolsado nunca cambia solo: lo que llegue después se avisa para revisarlo
            if ($status === 'APPROVED' && !$sameTx) {
                self::flag($order, $txId, 'duplicado', 'Wompi aprobó otra transacción (' . $txId . ') sobre un pedido ' . ($order['payment_status'] === 'aprobado' ? 'ya pagado' : 'reembolsado') . ': posible doble cobro, revisar en el panel de Wompi');
            } elseif ($status === 'APPROVED' && $order['payment_status'] === 'aprobado' && $order['paid_with'] !== 'wompi') {
                // Se había aprobado a mano y ahora Wompi lo confirma
                db()->update('orders', ['paid_with' => 'wompi', 'is_test_payment' => self::isSandbox() ? 1 : 0], 'id = :id', ['id' => (int) $order['id']]);
                Orders::history((int) $order['id'], 'Wompi confirmó el pago que se había aprobado a mano', 'Sistema');
            } elseif ($status === 'VOIDED' && $sameTx && $order['payment_status'] === 'aprobado') {
                self::flag($order, $txId, 'anulado', 'Wompi anuló la transacción ' . $txId . ' después de aprobada: revisar y, si corresponde, marcar el pago como reembolsado');
            }
            return $fresh();
        }

        // Un intento viejo que falla no debe afectar al que está en curso
        if ($order['payment_reference'] !== $reference && $status !== 'APPROVED') {
            return $order;
        }
        $type = (string) ($tx['payment_method_type'] ?? '');
        $details = json_encode([
            'status' => $status,
            'payment_method_type' => $type !== '' ? $type : null,
            'status_message' => $tx['status_message'] ?? null,
            'updated' => now(),
        ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

        if ($status === 'APPROVED') {
            $won = Orders::markPaid($order, $txId, 'Pago aprobado por Wompi (' . ($type !== '' ? self::methodLabel($type) : 'N/D') . ')' . (self::isSandbox() ? ' · PRUEBA, sin cobro real' : ''), $details, 'wompi', self::isSandbox());
            if (!$won && $fresh()['payment_transaction_id'] !== $txId) {
                self::flag($order, $txId, 'duplicado', 'Wompi aprobó dos transacciones casi al mismo tiempo (' . $txId . '): posible doble cobro, revisar en el panel de Wompi');
            }
        } elseif ($status === 'PENDING') {
            Orders::markPending($order, $txId, $details);
        } elseif (!self::hasPending((int) $order['id'])) {
            Orders::markRejected($order, $txId, 'Pago no aprobado en Wompi: ' . mb_strtolower(self::STATUSES[$status]), $details);
        }
        return $fresh();
    }

    /**
     * Guarda la transacción en el historial. Devuelve el estado vigente, o null si lo recibido es
     * anterior a lo que ya se sabía (Wompi no garantiza el orden de las notificaciones).
     */
    private static function record(array $order, array $tx, string $status, string $source): ?string
    {
        return db()->transaction(function (Database $db) use ($order, $tx, $status, $source): ?string {
            // Bloquea el pedido: el webhook y el regreso del cliente se procesan uno después del otro
            $db->query('SELECT id FROM orders WHERE id = ?' . ($db->driver() === 'mysql' ? ' FOR UPDATE' : ''), [(int) $order['id']])->fetch();
            $id = (string) $tx['id'];
            $row = $db->fetch('SELECT * FROM payment_transactions WHERE transaction_id = ?', [$id]);
            $data = [
                'status' => $status,
                'amount_in_cents' => (int) ($tx['amount_in_cents'] ?? 0),
                'currency' => mb_substr((string) ($tx['currency'] ?? ''), 0, 5),
                'payment_method_type' => mb_substr((string) ($tx['payment_method_type'] ?? ''), 0, 40) ?: ($row['payment_method_type'] ?? null),
                'status_message' => mb_substr((string) ($tx['status_message'] ?? ''), 0, 255) ?: null,
                'approved_at' => $row['approved_at'] ?? ($status === 'APPROVED' ? now() : null),
                'checked_at' => now(),
                'updated_at' => now(),
            ];
            if (!$row) {
                $db->insert('payment_transactions', $data + [
                    'order_id' => (int) $order['id'],
                    'transaction_id' => $id,
                    'reference' => mb_substr((string) $tx['reference'], 0, 80),
                    'environment' => self::environment(),
                    'source' => $source,
                    'created_at' => now(),
                ]);
                return $status;
            }
            $known = $row['status'];
            $accepted = $known === $status || match ($known) {
                'PENDING' => true,
                'APPROVED' => $status === 'VOIDED',
                'VOIDED' => false,
                default => in_array($status, ['APPROVED', 'VOIDED'], true), // DECLINED, ERROR
            };
            if (!$accepted) {
                $db->update('payment_transactions', ['checked_at' => now()], 'id = :id', ['id' => (int) $row['id']]);
                return null;
            }
            if ($known === $status) {
                unset($data['updated_at']); // Nada cambió: se conserva la fecha del último cambio real
            }
            $db->update('payment_transactions', $data, 'id = :id', ['id' => (int) $row['id']]);
            return $status;
        });
    }

    /** Marca una transacción para revisión, con historial y registro. Una sola vez por motivo. */
    private static function flag(array $order, string $txId, string $issue, string $message): void
    {
        $new = db()->query(
            'UPDATE payment_transactions SET issue = ?, issue_resolved_at = NULL, issue_resolved_by = NULL WHERE transaction_id = ? AND (issue IS NULL OR issue <> ?)',
            [$issue, $txId, $issue]
        )->rowCount() === 1;
        if (!$new) {
            return;
        }
        Orders::history((int) $order['id'], $message, 'Sistema');
        log_error('Wompi: ' . self::ISSUES[$issue], ['order' => $order['order_number'], 'tx' => $txId, 'tx_original' => $order['payment_transaction_id']]);
    }

    /** Nombre legible del medio de pago. */
    public static function methodLabel(?string $type): string
    {
        return [
            'CARD' => 'Tarjeta',
            'NEQUI' => 'Nequi',
            'PSE' => 'PSE',
            'BANCOLOMBIA_TRANSFER' => 'Botón Bancolombia',
            'BANCOLOMBIA_COLLECT' => 'Efectivo en corresponsal Bancolombia',
            'BANCOLOMBIA_QR' => 'QR Bancolombia',
            'BANCOLOMBIA_BNPL' => 'Compra y paga después',
            'DAVIPLATA' => 'Daviplata',
        ][(string) $type] ?? ($type ? ucfirst(strtolower(str_replace('_', ' ', $type))) : '—');
    }

    public static function statusBadge(string $status): string
    {
        $class = ['PENDING' => 'warning', 'APPROVED' => 'success', 'DECLINED' => 'danger', 'ERROR' => 'danger'][$status] ?? 'muted';
        return '<span class="badge badge-' . $class . '">' . e(self::STATUSES[$status] ?? $status) . '</span>';
    }

    /** GET autenticado con la llave privada. Devuelve el campo "data" o null si falla. */
    private static function apiGet(string $path, int $timeout): ?array
    {
        $body = self::httpGet(self::apiBase() . $path, $timeout);
        $json = $body !== null ? json_decode($body, true) : null;
        return is_array($json['data'] ?? null) ? $json['data'] : null;
    }

    private static function httpGet(string $url, int $timeout): ?string
    {
        // La llave privada va solo en la cabecera: nunca en la URL ni en los registros
        $headers = ['Accept: application/json', 'Authorization: Bearer ' . self::key('private')];
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(5, $timeout),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        if ($body === false || $code !== 200) {
            log_error('Wompi: falla al consultar la API', ['url' => $url, 'code' => $code, 'curl_error' => $err]);
            return null;
        }
        return (string) $body;
    }
}
