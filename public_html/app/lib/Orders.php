<?php
/**
 * Lógica de pedidos: creación desde el carrito, estados, inventario y correos.
 */
final class Orders
{
    public const STATUSES = [
        'nuevo'       => 'Nuevo',
        'procesando'  => 'En preparación',
        'enviado'     => 'Enviado',
        'listo'       => 'Listo para recoger',
        'completado'  => 'Completado',
        'cancelado'   => 'Cancelado',
    ];

    public const PAYMENT_STATUSES = [
        'pendiente'   => 'Pendiente',
        'aprobado'    => 'Aprobado',
        'rechazado'   => 'Rechazado',
        'reembolsado' => 'Reembolsado',
    ];

    /** $allowOnline = false oculta el pago en línea (p. ej. pedidos de $0, que Wompi no puede cobrar). */
    public static function paymentMethods(bool $allowOnline = true): array
    {
        $methods = [];
        if ($allowOnline && Wompi::enabled()) {
            $methods['wompi'] = [
                'label' => __('Pago en línea (Wompi)'),
                'description' => __('Tarjeta de crédito o débito, PSE, Nequi, Bancolombia y más. Pago 100% seguro.'),
            ];
        }
        if (setting('pay_transfer_enabled', '1') === '1') {
            $methods['transferencia'] = [
                'label' => __('Transferencia bancaria'),
                'description' => __('Te mostraremos los datos bancarios al confirmar el pedido.'),
            ];
        }
        if (setting('pay_cod_enabled', '0') === '1') {
            $methods['contraentrega'] = [
                'label' => __('Pago contra entrega'),
                'description' => __('Pagas en efectivo al recibir tu pedido o al recogerlo en el consultorio.'),
            ];
        }
        if (setting('pay_whatsapp_enabled', '1') === '1') {
            $methods['whatsapp'] = [
                'label' => __('Coordinar el pago por WhatsApp'),
                'description' => __('Finaliza tu pedido y te contactamos para acordar el pago.'),
            ];
        }
        return $methods;
    }

    public static function paymentLabel(string $method): string
    {
        return [
            'wompi' => __('Wompi (en línea)'),
            'transferencia' => __('Transferencia bancaria'),
            'contraentrega' => __('Contra entrega'),
            'whatsapp' => __('Por WhatsApp'),
        ][$method] ?? $method;
    }

    /**
     * Límite de pedidos para que nadie bloquee el inventario con pedidos falsos:
     * máximo 5 pedidos por hora por IP y 3 pedidos pendientes por correo.
     * Lanza UserFacingException con un mensaje amable si se supera.
     */
    public static function assertCanOrder(string $email): void
    {
        $perIp = (int) db()->fetchColumn(
            'SELECT COUNT(*) FROM orders WHERE ip = ? AND created_at > ?',
            [client_ip(), date('Y-m-d H:i:s', time() - 3600)]
        );
        $pending = (int) db()->fetchColumn(
            "SELECT COUNT(*) FROM orders WHERE customer_email = ? AND payment_status = 'pendiente' AND status <> 'cancelado'",
            [mb_strtolower($email)]
        );
        if ($perIp >= 5 || $pending >= 3) {
            throw new UserFacingException(__('Has hecho varios pedidos seguidos o tienes pedidos pendientes de pago. Completa o espera a que se resuelvan los anteriores, o escríbenos por WhatsApp y te ayudamos.'));
        }
    }

    /**
     * Crea el pedido a partir del carrito. Descuenta inventario dentro de
     * una transacción para evitar vender más unidades de las disponibles.
     */
    public static function createFromCart(array $customer, string $paymentMethod, string $deliveryMethod, ?array $destination = null): array
    {
        // El destino del formulario manda sobre el guardado en la sesión
        $destination = $destination ?? ['department' => $customer['department'] ?? '', 'city' => $customer['city'] ?? ''];
        $summary = Cart::summary($deliveryMethod, $destination);
        if (!$summary['lines']) {
            throw new UserFacingException(__('Tu carrito está vacío.'));
        }
        $ships = $summary['needs_shipping'] && $deliveryMethod === 'envio';
        if ($ships && !empty($summary['shipping_quote']['unavailable'])) {
            throw new UserFacingException(__('Por ahora no tenemos envíos a {ciudad}. Escríbenos por WhatsApp y lo coordinamos.', ['ciudad' => (string) ($destination['city'] ?? '')]));
        }
        if ($ships && !$summary['shipping_known']) {
            throw new UserFacingException(__('No pudimos calcular el envío a tu ciudad. Revisa el departamento y el municipio.'));
        }
        if ($ships && $paymentMethod === 'contraentrega' && $summary['shipping_quote'] && !$summary['shipping_quote']['cod']) {
            throw new UserFacingException(__('El pago contra entrega no está disponible para tu ciudad. Elige otro método de pago.'));
        }

        if ($paymentMethod === 'wompi' && (float) $summary['total'] <= 0) {
            throw new UserFacingException(__('El pago en línea no está disponible para pedidos sin valor a pagar. Elige otro método de pago.'));
        }

        return db()->transaction(function (Database $db) use ($summary, $customer, $paymentMethod, $deliveryMethod) {
            // Verificar y descontar inventario
            foreach ($summary['lines'] as $line) {
                $p = $line['product'];
                if ((int) $p['manage_stock']) {
                    $affected = $db->query(
                        'UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty2',
                        ['qty' => $line['quantity'], 'id' => (int) $p['id'], 'qty2' => $line['quantity']]
                    )->rowCount();
                    if ($affected === 0) {
                        throw new UserFacingException(__('No hay suficientes unidades de “{nombre}”. Revisa tu carrito.', ['nombre' => tr($p, 'name')]));
                    }
                }
            }

            $now = now();
            $orderId = $db->insert('orders', [
                'order_number'      => 'TMP-' . random_token(6),
                'access_token'      => random_token(24),
                'user_id'           => auth_user()['id'] ?? null,
                'lang'              => I18n::get(),
                'ip'                => client_ip(),
                'customer_name'     => $customer['name'],
                'customer_email'    => mb_strtolower($customer['email']),
                'customer_phone'    => $customer['phone'],
                'customer_document' => $customer['document'] ?: null,
                'delivery_method'   => $summary['needs_shipping'] ? $deliveryMethod : 'no_aplica',
                'address'           => $deliveryMethod === 'envio' && $summary['needs_shipping'] ? $customer['address'] : null,
                'city'              => $deliveryMethod === 'envio' && $summary['needs_shipping'] ? $customer['city'] : null,
                'department'        => $deliveryMethod === 'envio' && $summary['needs_shipping'] ? $customer['department'] : null,
                'notes'             => $customer['notes'] ?: null,
                'subtotal'          => $summary['subtotal'],
                'discount'          => $summary['discount'],
                'shipping'          => $summary['shipping'],
                'total'             => $summary['total'],
                'coupon_code'       => $summary['coupon']['code'] ?? null,
                'shipping_zone'     => $deliveryMethod === 'envio' && $summary['needs_shipping'] ? mb_substr((string) ($summary['shipping_quote']['zone']['name'] ?? ''), 0, 120) ?: null : null,
                'payment_method'    => $paymentMethod,
                'payment_status'    => 'pendiente',
                'status'            => 'nuevo',
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            $number = 'NE-' . str_pad((string) (1000 + $orderId), 5, '0', STR_PAD_LEFT);
            $db->update('orders', [
                'order_number' => $number,
                'payment_reference' => $number . '-' . strtoupper(substr(random_token(3), 0, 5)),
            ], 'id = :id', ['id' => $orderId]);

            foreach ($summary['lines'] as $line) {
                $p = $line['product'];
                $db->insert('order_items', [
                    'order_id'     => $orderId,
                    'product_id'   => (int) $p['id'],
                    'product_name' => tr($p, 'name'),
                    'product_type' => $p['product_type'],
                    'sku'          => $p['sku'],
                    'unit_price'   => $p['price'], // precio efectivo cobrado (oferta incluida)
                    'quantity'     => $line['quantity'],
                    'line_total'   => $line['line_total'],
                ]);
            }

            if (!empty($summary['coupon'])) {
                // Incremento condicionado: evita superar el límite de usos con compras simultáneas
                $ok = $db->query(
                    'UPDATE coupons SET used_count = used_count + 1 WHERE id = ? AND (max_uses IS NULL OR used_count < max_uses)',
                    [(int) $summary['coupon']['id']]
                )->rowCount();
                if (!$ok) {
                    unset($_SESSION['coupon']);
                    throw new UserFacingException(__('El cupón “{code}” acaba de agotarse. Lo retiramos de tu carrito; revisa el nuevo total.', ['code' => $summary['coupon']['code']]));
                }
            }

            self::history($orderId, 'Pedido creado (' . self::paymentLabel($paymentMethod) . ')', $customer['name']);
            return $db->fetch('SELECT * FROM orders WHERE id = ?', [$orderId]);
        });
    }

    public static function items(int $orderId): array
    {
        return db()->fetchAll('SELECT * FROM order_items WHERE order_id = ? ORDER BY id', [$orderId]);
    }

    public static function history(int $orderId, string $message, ?string $by = null): void
    {
        db()->insert('order_history', [
            'order_id' => $orderId,
            'message' => mb_substr($message, 0, 255),
            'created_by' => $by,
            'created_at' => now(),
        ]);
    }

    /**
     * Marca el pedido como pagado. Es atómico: si el webhook de Wompi y el
     * regreso del cliente llegan al mismo tiempo, solo uno de los dos lo
     * procesa (y se envía un solo correo).
     */
    public static function markPaid(array $order, string $transactionId, string $note, ?string $details = null): void
    {
        $now = now();
        $won = db()->query(
            "UPDATE orders SET payment_status = 'aprobado',
                status = CASE WHEN status IN ('nuevo', 'cancelado') THEN 'procesando' ELSE status END,
                payment_transaction_id = :tx, payment_details = :details, paid_at = :paid, updated_at = :upd
             WHERE id = :id AND payment_status <> 'aprobado'",
            [
                'tx' => $transactionId !== '' ? $transactionId : $order['payment_transaction_id'],
                'details' => $details ?? $order['payment_details'],
                'paid' => $now,
                'upd' => $now,
                'id' => (int) $order['id'],
            ]
        )->rowCount() === 1;
        if (!$won) {
            return;
        }
        // Si el pedido se había cancelado (y liberado inventario/cupón), se vuelve a reservar.
        // El dinero ya se recibió, así que no se bloquea aunque el inventario quede negativo.
        self::reserveAgain($order, false);
        self::history((int) $order['id'], $note, 'Sistema');
        $fresh = db()->fetch('SELECT * FROM orders WHERE id = ?', [$order['id']]);
        self::notify($fresh, 'paid');
    }

    public static function markRejected(array $order, string $transactionId, string $note, ?string $details = null): void
    {
        // Nunca se revierte automáticamente un pago aprobado, ni se procesa dos veces
        $changed = db()->query(
            "UPDATE orders SET payment_status = 'rechazado', payment_transaction_id = :tx, payment_details = :details, updated_at = :upd
             WHERE id = :id AND payment_status NOT IN ('aprobado', 'rechazado')",
            [
                'tx' => $transactionId !== '' ? $transactionId : $order['payment_transaction_id'],
                'details' => $details ?? $order['payment_details'],
                'upd' => now(),
                'id' => (int) $order['id'],
            ]
        )->rowCount() === 1;
        if (!$changed) {
            return;
        }
        self::restoreStock($order);
        self::history((int) $order['id'], $note, 'Sistema');
    }

    /**
     * Libera la reserva de un pedido (una sola vez): devuelve las unidades
     * al inventario y el uso del cupón, si tenía uno.
     */
    public static function restoreStock(array $order): void
    {
        db()->transaction(function (Database $db) use ($order) {
            $claimed = $db->query('UPDATE orders SET stock_restored = 1 WHERE id = ? AND stock_restored = 0', [(int) $order['id']])->rowCount() === 1;
            if (!$claimed) {
                return;
            }
            self::adjustStock((int) $order['id'], 1);
            $coupon = $db->fetchColumn('SELECT coupon_code FROM orders WHERE id = ?', [(int) $order['id']]);
            if ($coupon) {
                $db->query('UPDATE coupons SET used_count = used_count - 1 WHERE code = ? AND used_count > 0', [$coupon]);
            }
        });
    }

    /**
     * Vuelve a reservar inventario y cupón de un pedido que había sido liberado.
     * Con $strict = true falla (UserFacingException) si ya no hay unidades suficientes.
     */
    public static function reserveAgain(array $order, bool $strict = true): void
    {
        db()->transaction(function (Database $db) use ($order, $strict) {
            $claimed = $db->query('UPDATE orders SET stock_restored = 0 WHERE id = ? AND stock_restored = 1', [(int) $order['id']])->rowCount() === 1;
            if (!$claimed) {
                return;
            }
            foreach (self::items((int) $order['id']) as $item) {
                if (!$item['product_id']) {
                    continue;
                }
                $sql = 'UPDATE products SET stock = stock - :q WHERE id = :id AND manage_stock = 1' . ($strict ? ' AND stock >= :q2' : '');
                $params = ['q' => (int) $item['quantity'], 'id' => (int) $item['product_id']] + ($strict ? ['q2' => (int) $item['quantity']] : []);
                $affected = $db->query($sql, $params)->rowCount();
                if ($strict && $affected === 0) {
                    $managed = (int) $db->fetchColumn('SELECT manage_stock FROM products WHERE id = ?', [(int) $item['product_id']]);
                    if ($managed) {
                        throw new UserFacingException(__('Lo sentimos, “{nombre}” ya no tiene unidades suficientes. Escríbenos por WhatsApp y te ayudamos.', ['nombre' => $item['product_name']]));
                    }
                }
            }
            $coupon = $db->fetchColumn('SELECT coupon_code FROM orders WHERE id = ?', [(int) $order['id']]);
            if ($coupon) {
                // Mismo incremento condicionado que al crear el pedido: si mientras tanto otro cliente
                // tomó el último uso, un reintento de pago ($strict) no puede pasar del límite.
                // Con $strict = false (pago ya recibido) se cuenta siempre.
                $taken = $db->query(
                    'UPDATE coupons SET used_count = used_count + 1 WHERE code = ?' . ($strict ? ' AND (max_uses IS NULL OR used_count < max_uses)' : ''),
                    [$coupon]
                )->rowCount();
                if ($strict && $taken === 0 && $db->fetchColumn('SELECT COUNT(*) FROM coupons WHERE code = ?', [$coupon])) {
                    throw new UserFacingException(__('El cupón “{code}” de este pedido ya se agotó. Haz un pedido nuevo o escríbenos por WhatsApp y te ayudamos.', ['code' => $coupon]));
                }
            }
        });
    }

    private static function adjustStock(int $orderId, int $direction): void
    {
        foreach (self::items($orderId) as $item) {
            if ($item['product_id']) {
                db()->query(
                    'UPDATE products SET stock = stock + :qty WHERE id = :id AND manage_stock = 1',
                    ['qty' => $direction * (int) $item['quantity'], 'id' => (int) $item['product_id']]
                );
            }
        }
    }

    /**
     * Cancela pedidos sin pagar que llevan demasiado tiempo pendientes y libera
     * su inventario y cupón. Wompi: 'pending_order_hours'; transferencia, WhatsApp
     * y contra entrega: 'pending_manual_order_hours' (0 = nunca). El plazo cuenta
     * desde la última actividad del pedido (updated_at: creación, reintento de
     * pago o evento de la pasarela), no desde created_at. No se envía correo al
     * cliente (igual que antes con Wompi).
     */
    public static function expireStale(): void
    {
        $groups = [
            ['hours' => max(1, (int) setting('pending_order_hours', 48)), 'methods' => ['wompi'], 'label' => 'pago no completado'],
            ['hours' => max(0, (int) setting('pending_manual_order_hours', 72)), 'methods' => ['transferencia', 'whatsapp', 'contraentrega'], 'label' => 'pedido sin pago ni confirmación'],
        ];
        foreach ($groups as $g) {
            if ($g['hours'] <= 0) {
                continue;
            }
            $limit = date('Y-m-d H:i:s', time() - $g['hours'] * 3600);
            $in = implode(',', array_fill(0, count($g['methods']), '?'));
            $stale = db()->fetchAll(
                "SELECT * FROM orders WHERE payment_method IN ($in) AND payment_status = 'pendiente' AND status = 'nuevo' AND COALESCE(updated_at, created_at) < ?",
                array_merge($g['methods'], [$limit])
            );
            foreach ($stale as $order) {
                $cancelled = db()->query(
                    "UPDATE orders SET status = 'cancelado', updated_at = ? WHERE id = ? AND status = 'nuevo' AND payment_status = 'pendiente' AND COALESCE(updated_at, created_at) < ?",
                    [now(), (int) $order['id'], $limit]
                )->rowCount() === 1;
                if (!$cancelled) {
                    continue;
                }
                self::restoreStock($order);
                self::history((int) $order['id'], 'Cancelado automáticamente: ' . $g['label'] . ' en ' . $g['hours'] . ' horas', 'Sistema');
            }
        }
    }

    /**
     * Versión para las rutas públicas (tienda, carrito, checkout): ejecuta
     * expireStale() como máximo una vez cada 10 minutos y nunca rompe la página.
     */
    public static function expireStaleLazy(): void
    {
        try {
            $last = (int) db()->fetchColumn("SELECT setting_value FROM settings WHERE setting_key = 'last_expire_check'");
            if (time() - $last < 600) {
                return;
            }
            save_setting('last_expire_check', (string) time());
            self::expireStale();
        } catch (Throwable $e) {
            log_error('expireStaleLazy: ' . $e->getMessage());
        }
    }

    /** Enlace con token de acceso (solo para correos enviados al cliente). */
    public static function orderUrl(array $order): string
    {
        return '/pedido/' . $order['order_number'] . '/?t=' . $order['access_token'];
    }

    /** URL del pedido sin token (requiere permiso en la sesión o ser el dueño). */
    public static function publicUrl(array $order): string
    {
        return '/pedido/' . $order['order_number'] . '/';
    }

    public static function grantAccess(array $order): void
    {
        $access = $_SESSION['orders_access'] ?? [];
        $access[$order['order_number']] = true;
        $_SESSION['orders_access'] = array_slice($access, -20, null, true);
    }

    public static function hasAccess(array $order): bool
    {
        return !empty($_SESSION['orders_access'][$order['order_number']]);
    }

    /** Último estado reportado por la pasarela (APPROVED, PENDING, DECLINED…) o null. */
    public static function gatewayStatus(array $order): ?string
    {
        $details = $order['payment_details'] ? json_decode((string) $order['payment_details'], true) : null;
        return is_array($details) && !empty($details['status']) ? strtoupper((string) $details['status']) : null;
    }

    /** Envía los correos de un evento del pedido: 'created' o 'paid'. */
    public static function notify(array $order, string $event): void
    {
        $items = self::items((int) $order['id']);
        $data = ['order' => $order, 'items' => $items, 'event' => $event];
        // Al cliente: en el idioma en que hizo el pedido
        I18n::with($order['lang'] ?? 'es', function () use ($order, $event, $data) {
            $subject = $event === 'paid'
                ? __('¡Pago confirmado! Pedido {n}', ['n' => $order['order_number']])
                : __('Recibimos tu pedido {n}', ['n' => $order['order_number']]);
            Mailer::sendTemplate($order['customer_email'], $subject, 'order', $data + ['forAdmin' => false]);
        });

        // Al consultorio: siempre en español
        $adminEmail = (string) setting('orders_email', setting('email'));
        if ($adminEmail !== '') {
            I18n::with('es', function () use ($order, $event, $data, $adminEmail) {
                $adminSubject = ($event === 'paid' ? 'Pago aprobado · ' : 'Nuevo pedido · ') . $order['order_number'] . ' · ' . money($order['total'])
                    . (($order['lang'] ?? 'es') === 'en' ? ' · [EN]' : '');
                Mailer::sendTemplate($adminEmail, $adminSubject, 'order', $data + ['forAdmin' => true], $order['customer_email']);
            });
        }
    }

    /** Correo al cliente con el estado actual del pedido (en su idioma). Incluye la guía si ya se envió. */
    public static function notifyStatus(array $order): bool
    {
        return (bool) I18n::with($order['lang'] ?? 'es', fn () => Mailer::sendTemplate(
            $order['customer_email'],
            __('Actualización de tu pedido {n}', ['n' => $order['order_number']]),
            'order-status',
            ['order' => $order]
        ));
    }

    /**
     * Registra el envío de un pedido: transportadora, número de guía y enlace de rastreo
     * (si no se da, se arma con Shipping::trackingUrl()). Pasa el pedido a "Enviado" si aún
     * no estaba enviado/completado/cancelado, deja historial y, con $notify, avisa al cliente.
     * Devuelve el pedido actualizado. Lanza UserFacingException si los datos no son válidos.
     */
    public static function registerShipment(int $orderId, string $carrier, string $trackingNumber, ?string $trackingUrl = null, ?string $by = null, bool $notify = false): array
    {
        $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [$orderId]);
        if (!$order) {
            throw new UserFacingException('El pedido no existe.');
        }
        $carrier = Shipping::carrierName(mb_substr(trim($carrier), 0, 80));
        $trackingNumber = mb_substr(trim($trackingNumber), 0, 80);
        $trackingUrl = trim((string) $trackingUrl);
        if ($carrier === '' || $trackingNumber === '') {
            throw new UserFacingException('Escribe la transportadora y el número de guía.');
        }
        if ($trackingUrl !== '' && !preg_match('#^https?://[^\s]+$#i', $trackingUrl)) {
            throw new UserFacingException('El enlace de rastreo debe empezar por http:// o https://');
        }
        $url = $trackingUrl !== '' ? mb_substr($trackingUrl, 0, 255) : Shipping::trackingUrl($carrier, $trackingNumber);
        $changes = [
            'shipping_carrier' => $carrier,
            'tracking_number' => $trackingNumber,
            'tracking_url' => $url,
            'shipped_at' => $order['shipped_at'] ?: now(),
            'updated_at' => now(),
        ];
        $statusChanged = !in_array($order['status'], ['enviado', 'completado', 'cancelado'], true);
        if ($statusChanged) {
            $changes['status'] = 'enviado';
        }
        db()->update('orders', $changes, 'id = :id', ['id' => $orderId]);
        $fresh = db()->fetch('SELECT * FROM orders WHERE id = ?', [$orderId]);
        $msg = 'Envío registrado: ' . $carrier . ', guía ' . $trackingNumber . ($statusChanged ? ' (estado: Enviado)' : '');
        if ($notify) {
            self::notifyStatus($fresh);
            $msg .= ', cliente notificado por correo';
        }
        self::history($orderId, $msg, $by);
        return $fresh;
    }

    /**
     * "Volver a comprar": pone en el carrito los productos del pedido que siguen disponibles
     * (con el precio de hoy). Si no hay unidades suficientes agrega las que haya.
     * @return array{added: int, skipped: string[], adjusted: string[]}
     */
    public static function reorder(array $order): array
    {
        $added = 0;
        $skipped = [];
        $adjusted = [];
        foreach (self::items((int) $order['id']) as $item) {
            $pid = (int) $item['product_id'];
            if (!$pid) {
                $skipped[] = $item['product_name'];
                continue;
            }
            $before = (int) (Cart::items()[$pid] ?? 0);
            $wanted = max(1, (int) $item['quantity']);
            [$ok] = Cart::add($pid, $wanted);
            if (!$ok) {
                $skipped[] = $item['product_name'];
                continue;
            }
            $added++;
            if ((int) (Cart::items()[$pid] ?? 0) < $before + $wanted) {
                $adjusted[] = $item['product_name'];
            }
        }
        return ['added' => $added, 'skipped' => $skipped, 'adjusted' => $adjusted];
    }

    public static function statusBadge(string $status): string
    {
        $class = ['nuevo' => 'info', 'procesando' => 'warning', 'enviado' => 'primary', 'listo' => 'primary', 'completado' => 'success', 'cancelado' => 'muted'][$status] ?? 'muted';
        return '<span class="badge badge-' . $class . '">' . e(__(self::STATUSES[$status] ?? $status)) . '</span>';
    }

    public static function paymentBadge(string $status): string
    {
        $class = ['pendiente' => 'warning', 'aprobado' => 'success', 'rechazado' => 'danger', 'reembolsado' => 'muted'][$status] ?? 'muted';
        return '<span class="badge badge-' . $class . '">' . e(__(self::PAYMENT_STATUSES[$status] ?? $status)) . '</span>';
    }
}
