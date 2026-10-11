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

    public static function paymentMethods(): array
    {
        $methods = [];
        if (Wompi::enabled()) {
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
     * Crea el pedido a partir del carrito. Descuenta inventario dentro de
     * una transacción para evitar vender más unidades de las disponibles.
     */
    public static function createFromCart(array $customer, string $paymentMethod, string $deliveryMethod): array
    {
        $summary = Cart::summary($deliveryMethod);
        if (!$summary['lines']) {
            throw new UserFacingException(__('Tu carrito está vacío.'));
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
                    'unit_price'   => $p['price'],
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
                $db->query('UPDATE coupons SET used_count = used_count + 1 WHERE code = ?', [$coupon]);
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
     * Cancela pedidos con pago en línea que llevan demasiado tiempo pendientes
     * y libera su inventario. Se ejecuta de forma perezosa (sin cron).
     */
    public static function expireStale(): void
    {
        $hours = max(1, (int) setting('pending_order_hours', 48));
        $limit = date('Y-m-d H:i:s', time() - $hours * 3600);
        $stale = db()->fetchAll(
            "SELECT * FROM orders WHERE payment_method = 'wompi' AND payment_status = 'pendiente' AND status = 'nuevo' AND created_at < ?",
            [$limit]
        );
        foreach ($stale as $order) {
            $cancelled = db()->query(
                "UPDATE orders SET status = 'cancelado', updated_at = ? WHERE id = ? AND status = 'nuevo' AND payment_status = 'pendiente'",
                [now(), (int) $order['id']]
            )->rowCount() === 1;
            if (!$cancelled) {
                continue;
            }
            self::restoreStock($order);
            self::history((int) $order['id'], 'Cancelado automáticamente: pago no completado en ' . $hours . ' horas', 'Sistema');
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
