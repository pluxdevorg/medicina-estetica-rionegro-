<?php
/**
 * Validación y cálculo de cupones de descuento.
 *
 * Tipos (discount_type): 'percent' (con tope opcional max_discount), 'fixed' y 'free_shipping'.
 * Alcance (applies_to): 'all' | 'fisico' | 'servicio' | 'categories' | 'products' (ids en applies_ids)
 * y exclude_sale_items = 1 deja por fuera los productos que ya tienen precio rebajado.
 * El descuento se calcula SOLO sobre las líneas elegibles del carrito.
 */
final class Coupons
{
    public const TYPES = ['percent' => 'Porcentaje (%)', 'fixed' => 'Valor fijo ($)', 'free_shipping' => 'Envío gratis'];
    public const SCOPES = ['all' => 'Toda la tienda', 'fisico' => 'Solo productos', 'servicio' => 'Solo servicios (paquetes)', 'categories' => 'Categorías', 'products' => 'Productos específicos'];

    public static function find(string $code): ?array
    {
        return db()->fetch('SELECT * FROM coupons WHERE code = ? AND is_active = 1', [mb_strtoupper(trim($code))]);
    }

    /**
     * $lines: líneas de Cart::summary() (['product' => fila con precio efectivo, 'quantity', 'line_total']).
     * Sin líneas no se revisa el alcance (compatibilidad con llamadas antiguas).
     * @return array{0: ?array, 1: ?string} [cupón válido, mensaje de error]
     */
    public static function validate(string $code, float $subtotal, ?string $email = null, ?string $phone = null, array $lines = []): array
    {
        $coupon = self::find($code);
        if (!$coupon) {
            return [null, __('El cupón no existe o no está activo.')];
        }
        $now = now();
        if ($coupon['starts_at'] && $coupon['starts_at'] > $now) {
            return [null, __('Este cupón aún no está vigente.')];
        }
        if ($coupon['expires_at'] && $coupon['expires_at'] < $now) {
            return [null, __('Este cupón ya venció.')];
        }
        if ($coupon['max_uses'] !== null && (int) $coupon['used_count'] >= (int) $coupon['max_uses']) {
            return [null, __('Este cupón ya alcanzó su límite de usos.')];
        }
        if ($subtotal < (float) $coupon['min_subtotal']) {
            return [null, __('Este cupón aplica para compras desde {monto}.', ['monto' => money($coupon['min_subtotal'])])];
        }
        if ((int) $coupon['first_order_only'] && ($email || $phone) && self::hasPriorOrder((string) $email, (string) $phone)) {
            return [null, __('Este cupón es exclusivo para tu primera compra.')];
        }
        $perCustomer = $coupon['max_uses_per_customer'] ?? null;
        if ($perCustomer !== null && (int) $perCustomer > 0 && $email && self::usesByEmail($coupon['code'], $email) >= (int) $perCustomer) {
            return [null, (int) $perCustomer === 1
                ? __('Ya usaste este cupón en una compra anterior.')
                : __('Ya usaste este cupón el máximo de {n} veces permitido.', ['n' => (int) $perCustomer])];
        }
        if ($lines) {
            if (($coupon['discount_type'] ?? '') === 'free_shipping') {
                $physical = array_filter($lines, fn ($l) => ($l['product']['product_type'] ?? '') === 'fisico');
                if (!$physical) {
                    return [null, __('Este cupón es de envío gratis y tu carrito no tiene productos para enviar.')];
                }
            }
            if (!self::eligibleLines($coupon, $lines)) {
                return [null, __('Este cupón no aplica para los productos de tu carrito.')];
            }
        }
        return [$coupon, null];
    }

    /** ¿El producto ya tiene precio rebajado (oferta programada o "precio antes" mayor)? */
    public static function isSaleItem(array $product): bool
    {
        return !empty($product['on_sale']) || (float) ($product['compare_price'] ?? 0) > (float) ($product['price'] ?? 0);
    }

    /** Líneas del carrito a las que aplica el cupón. */
    public static function eligibleLines(array $coupon, array $lines): array
    {
        $scope = $coupon['applies_to'] ?? 'all';
        $ids = array_filter(array_map('intval', explode(',', (string) ($coupon['applies_ids'] ?? ''))));
        return array_values(array_filter($lines, function ($line) use ($coupon, $scope, $ids) {
            $p = $line['product'];
            if ((int) ($coupon['exclude_sale_items'] ?? 0) && self::isSaleItem($p)) {
                return false;
            }
            return match ($scope) {
                'fisico', 'servicio' => ($p['product_type'] ?? '') === $scope,
                'categories' => in_array((int) ($p['category_id'] ?? 0), $ids, true),
                // Un cupón para un servicio cubre también sus paquetes y opciones
                'products' => in_array((int) $p['id'], $ids, true) || in_array((int) ($p['parent_id'] ?? 0), $ids, true),
                default => true,
            };
        }));
    }

    /**
     * Descuento en pesos (envío gratis = 0: lo aplica Cart::summary()).
     * Con $lines se calcula solo sobre las líneas elegibles; sin ellas, sobre $subtotal.
     */
    public static function discountFor(array $coupon, float $subtotal, array $lines = []): float
    {
        if (($coupon['discount_type'] ?? '') === 'free_shipping') {
            return 0.0;
        }
        $base = $lines ? array_sum(array_column(self::eligibleLines($coupon, $lines), 'line_total')) : $subtotal;
        $value = (float) $coupon['discount_value'];
        if ($coupon['discount_type'] === 'percent') {
            $discount = round($base * $value / 100);
            $cap = $coupon['max_discount'] ?? null;
            if ($cap !== null && $cap !== '' && (float) $cap > 0) {
                $discount = min($discount, (float) $cap);
            }
        } else {
            $discount = $value;
        }
        return (float) min($base, $subtotal, max(0, $discount));
    }

    public static function isFreeShipping(?array $coupon): bool
    {
        return $coupon !== null && ($coupon['discount_type'] ?? '') === 'free_shipping';
    }

    /**
     * Correo normalizado SOLO para comparar: minúsculas, sin "+etiqueta" y,
     * en Gmail, sin puntos (a.b+x@gmail.com = ab@gmail.com).
     */
    public static function normalizeEmail(string $email): string
    {
        $email = mb_strtolower(trim($email));
        $at = strrpos($email, '@');
        if ($at === false) {
            return $email;
        }
        $local = substr($email, 0, $at);
        $domain = substr($email, $at + 1);
        $local = explode('+', $local, 2)[0];
        if ($domain === 'gmail.com' || $domain === 'googlemail.com') {
            $local = str_replace('.', '', $local);
            $domain = 'gmail.com';
        }
        return $local . '@' . $domain;
    }

    /** Celular solo con dígitos y sin el indicativo 57 (vacío si tiene menos de 7 dígitos). */
    private static function phoneKey(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 12 && str_starts_with($digits, '57')) {
            $digits = substr($digits, 2);
        }
        return strlen($digits) >= 7 ? $digits : '';
    }

    /** Prefiltro SQL por inicial y dominio del correo normalizado (la comparación exacta se hace en PHP). */
    private static function emailPrefilter(string $emailKey, array &$params): ?string
    {
        if ($emailKey === '' || !str_contains($emailKey, '@')) {
            return null;
        }
        [$local, $domain] = explode('@', $emailKey, 2);
        $esc = fn (string $v) => addcslashes($v, '\%_');
        $domains = $domain === 'gmail.com' ? ['gmail.com', 'googlemail.com'] : [$domain];
        $parts = [];
        foreach ($domains as $d) {
            $parts[] = 'customer_email LIKE ?';
            $params[] = $esc(mb_substr($local, 0, 1)) . '%@' . $esc($d);
        }
        return '(' . implode(' OR ', $parts) . ')';
    }

    /** Pedidos "vivos" (no cancelados ni con pago rechazado) del mismo correo normalizado que usaron el cupón. */
    public static function usesByEmail(string $code, string $email): int
    {
        $emailKey = self::normalizeEmail($email);
        $params = [mb_strtoupper($code)];
        $filter = self::emailPrefilter($emailKey, $params);
        if ($filter === null) {
            return 0;
        }
        $rows = db()->fetchAll(
            "SELECT customer_email FROM orders WHERE coupon_code = ? AND status <> 'cancelado' AND payment_status <> 'rechazado' AND $filter",
            $params
        );
        return count(array_filter($rows, fn ($r) => self::normalizeEmail($r['customer_email']) === $emailKey));
    }

    /** ¿Hay un pedido "vivo" (no cancelado ni con pago rechazado) del mismo correo o celular? */
    private static function hasPriorOrder(string $email, string $phone): bool
    {
        $emailKey = self::normalizeEmail($email);
        $phoneKey = self::phoneKey($phone);
        $where = [];
        $params = [];
        if ($f = self::emailPrefilter($emailKey, $params)) {
            $where[] = $f;
        }
        if ($phoneKey !== '') {
            $clean = "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(customer_phone, ' ', ''), '-', ''), '(', ''), ')', ''), '+', ''), '.', '')";
            $where[] = "$clean LIKE ?";
            $params[] = '%' . substr($phoneKey, -7);
        }
        if (!$where) {
            return false;
        }
        $rows = db()->fetchAll(
            "SELECT customer_email, customer_phone FROM orders WHERE status <> 'cancelado' AND payment_status <> 'rechazado' AND (" . implode(' OR ', $where) . ')',
            $params
        );
        foreach ($rows as $row) {
            if ($emailKey !== '' && self::normalizeEmail($row['customer_email']) === $emailKey) {
                return true;
            }
            if ($phoneKey !== '' && self::phoneKey((string) $row['customer_phone']) === $phoneKey) {
                return true;
            }
        }
        return false;
    }
}
