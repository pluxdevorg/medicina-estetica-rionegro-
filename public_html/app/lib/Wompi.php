<?php
/**
 * Integración con la pasarela de pagos Wompi (Bancolombia) — Web Checkout.
 * Documentación: https://docs.wompi.co/docs/colombia/widget-checkout-web/
 *
 * Flujo:
 *  1. El cliente confirma el pedido → se redirige a checkout.wompi.co con
 *     una firma de integridad (SHA256) que impide alterar el monto.
 *  2. Wompi devuelve al cliente a /pago/wompi/retorno/?id=TRANSACCION y
 *     consultamos la transacción directamente a la API de Wompi.
 *  3. Además Wompi notifica a /pago/wompi/eventos/ (webhook) con una
 *     firma (checksum) que verificamos con el secreto de eventos.
 */
final class Wompi
{
    public static function enabled(): bool
    {
        return setting('wompi_enabled', '0') === '1'
            && setting('wompi_public_key') !== ''
            && setting('wompi_integrity_secret') !== '';
    }

    public static function isSandbox(): bool
    {
        return str_starts_with((string) setting('wompi_public_key'), 'pub_test_');
    }

    private static function apiBase(): string
    {
        return self::isSandbox() ? 'https://sandbox.wompi.co/v1' : 'https://production.wompi.co/v1';
    }

    public static function amountInCents(float $amount): int
    {
        return (int) round($amount * 100);
    }

    public static function checkoutUrl(array $order): string
    {
        $amount = self::amountInCents((float) $order['total']);
        $reference = $order['payment_reference'];
        $signature = hash('sha256', $reference . $amount . 'COP' . setting('wompi_integrity_secret'));

        $params = [
            'public-key'                  => setting('wompi_public_key'),
            'currency'                    => 'COP',
            'amount-in-cents'             => $amount,
            'reference'                   => $reference,
            'signature:integrity'         => $signature,
            'redirect-url'                => absolute_url('/pago/wompi/retorno/'),
            'customer-data:email'         => $order['customer_email'],
            'customer-data:full-name'     => $order['customer_name'],
            'customer-data:phone-number'  => preg_replace('/\D+/', '', (string) $order['customer_phone']),
            'customer-data:phone-number-prefix' => '+57',
        ];
        if (!empty($order['customer_document'])) {
            $params['customer-data:legal-id'] = $order['customer_document'];
            $params['customer-data:legal-id-type'] = 'CC';
        }
        if ($order['delivery_method'] === 'envio' && !empty($order['address'])) {
            $params['shipping-address:address-line-1'] = $order['address'];
            $params['shipping-address:country'] = 'CO';
            $params['shipping-address:city'] = $order['city'];
            $params['shipping-address:region'] = $order['department'];
            $params['shipping-address:phone-number'] = preg_replace('/\D+/', '', (string) $order['customer_phone']);
        }
        return 'https://checkout.wompi.co/p/?' . http_build_query($params);
    }

    /** Consulta una transacción en la API pública de Wompi. */
    public static function fetchTransaction(string $id): ?array
    {
        if (!preg_match('/^[A-Za-z0-9_-]{5,80}$/', $id)) {
            return null;
        }
        $url = self::apiBase() . '/transactions/' . rawurlencode($id);
        $response = self::httpGet($url);
        $data = $response ? json_decode($response, true) : null;
        return $data['data'] ?? null;
    }

    /** Verifica la firma de un evento enviado por Wompi al webhook. */
    public static function verifyEvent(array $event): bool
    {
        $secret = (string) setting('wompi_events_secret');
        $props = $event['signature']['properties'] ?? null;
        $checksum = $event['signature']['checksum'] ?? null;
        if ($secret === '' || !is_array($props) || !is_string($checksum) || !isset($event['timestamp'])) {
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
     * Aplica el estado de una transacción de Wompi al pedido correspondiente.
     * Solo se acepta si la referencia, el monto y la moneda coinciden.
     */
    public static function applyTransaction(array $tx): ?array
    {
        $reference = (string) ($tx['reference'] ?? '');
        $order = db()->fetch('SELECT * FROM orders WHERE payment_reference = ?', [$reference]);
        if (!$order && preg_match('/^(NE-\d+)-[A-F0-9]{5}$/', $reference, $m)) {
            // Referencia de un intento anterior (el cliente reintentó el pago):
            // se ubica el pedido por su número; el monto se verifica igual abajo.
            $order = db()->fetch('SELECT * FROM orders WHERE order_number = ?', [$m[1]]);
        }
        if (!$order) {
            log_error('Wompi: referencia desconocida', ['reference' => $reference]);
            return null;
        }
        // Un rechazo de un intento viejo no debe afectar un intento nuevo en curso
        if ($order['payment_reference'] !== $reference && strtoupper((string) ($tx['status'] ?? '')) !== 'APPROVED') {
            return $order;
        }
        $expectedAmount = self::amountInCents((float) $order['total']);
        if ((int) ($tx['amount_in_cents'] ?? 0) !== $expectedAmount || ($tx['currency'] ?? '') !== 'COP') {
            log_error('Wompi: monto no coincide', ['order' => $order['order_number'], 'tx' => $tx['id'] ?? null]);
            return $order;
        }

        $status = strtoupper((string) ($tx['status'] ?? ''));
        $details = json_encode([
            'status' => $status,
            'payment_method_type' => $tx['payment_method_type'] ?? null,
            'status_message' => $tx['status_message'] ?? null,
            'updated' => now(),
        ], JSON_UNESCAPED_UNICODE);

        if ($status === 'APPROVED') {
            Orders::markPaid($order, (string) ($tx['id'] ?? ''), 'Pago aprobado por Wompi (' . ($tx['payment_method_type'] ?? 'N/D') . ')', $details);
        } elseif (in_array($status, ['DECLINED', 'VOIDED', 'ERROR'], true)) {
            Orders::markRejected($order, (string) ($tx['id'] ?? ''), 'Pago ' . strtolower($status) . ' en Wompi', $details);
        } else {
            db()->update('orders', [
                'payment_transaction_id' => (string) ($tx['id'] ?? ''),
                'payment_details' => $details,
                'updated_at' => now(),
            ], 'id = :id', ['id' => $order['id']]);
        }
        return db()->fetch('SELECT * FROM orders WHERE id = ?', [$order['id']]);
    }

    private static function httpGet(string $url): ?string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
            ]);
            $body = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return ($body !== false && $code < 400) ? $body : null;
        }
        $ctx = stream_context_create(['http' => ['timeout' => 20, 'header' => "Accept: application/json\r\n"]]);
        $body = @file_get_contents($url, false, $ctx);
        return $body === false ? null : $body;
    }
}
