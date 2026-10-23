<?php
/**
 * Carrito de compras guardado en la sesión.
 * Los precios SIEMPRE se recalculan desde la base de datos, nunca
 * se confía en precios enviados por el navegador.
 */
final class Cart
{
    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }

    public static function add(int $productId, int $qty = 1): array
    {
        $product = self::product($productId);
        if (!$product) {
            return [false, __('El producto no está disponible.')];
        }
        $current = $_SESSION['cart'][$productId] ?? 0;
        $wanted = max(1, $current + $qty);
        $max = self::maxQuantity($product);
        if ($max < 1) {
            return [false, __('Lo sentimos, este producto está agotado.')];
        }
        if ($wanted > $max) {
            $_SESSION['cart'][$productId] = $max;
            return [true, __('Solo hay {n} unidades disponibles; ajustamos la cantidad.', ['n' => $max])];
        }
        $_SESSION['cart'][$productId] = $wanted;
        return [true, __('“{nombre}” se agregó al carrito.', ['nombre' => tr($product, 'name')])];
    }

    public static function update(int $productId, int $qty): void
    {
        if ($qty <= 0) {
            self::remove($productId);
            return;
        }
        $product = self::product($productId);
        if (!$product) {
            self::remove($productId);
            return;
        }
        $_SESSION['cart'][$productId] = min($qty, self::maxQuantity($product));
        if ($_SESSION['cart'][$productId] <= 0) {
            self::remove($productId);
        }
    }

    public static function remove(int $productId): void
    {
        unset($_SESSION['cart'][$productId]);
    }

    public static function clear(): void
    {
        unset($_SESSION['cart'], $_SESSION['coupon']);
    }

    public static function maxQuantity(array $product): int
    {
        return (int) $product['manage_stock'] ? max(0, (int) $product['stock']) : 99;
    }

    private static function product(int $id): ?array
    {
        return db()->fetch('SELECT * FROM products WHERE id = ? AND is_active = 1', [$id]);
    }

    /**
     * Calcula el detalle completo: líneas, subtotal, descuento, envío y total.
     * $deliveryMethod: 'envio' | 'recoger'
     */
    public static function summary(string $deliveryMethod = 'envio'): array
    {
        $lines = [];
        $subtotal = 0.0;
        $needsShipping = false;
        $items = self::items();

        if ($items) {
            $ids = array_map('intval', array_keys($items));
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $products = db()->fetchAll("SELECT * FROM products WHERE is_active = 1 AND id IN ($placeholders)", $ids);
            $byId = array_column($products, null, 'id');
            foreach ($items as $id => $qty) {
                $product = $byId[$id] ?? null;
                if (!$product) {
                    self::remove((int) $id);
                    continue;
                }
                $qty = min((int) $qty, self::maxQuantity($product));
                if ($qty <= 0) {
                    self::remove((int) $id);
                    continue;
                }
                $lineTotal = (float) $product['price'] * $qty;
                $subtotal += $lineTotal;
                if ($product['product_type'] === 'fisico') {
                    $needsShipping = true;
                }
                $lines[] = ['product' => $product, 'quantity' => $qty, 'line_total' => $lineTotal];
            }
        }

        $coupon = null;
        $discount = 0.0;
        $couponError = null;
        if (!empty($_SESSION['coupon'])) {
            [$coupon, $couponError] = Coupons::validate($_SESSION['coupon'], $subtotal, auth_user()['email'] ?? null, auth_user()['phone'] ?? null);
            if ($coupon) {
                $discount = Coupons::discountFor($coupon, $subtotal);
            } else {
                unset($_SESSION['coupon']);
            }
        }

        $shipping = 0.0;
        if ($needsShipping && $deliveryMethod === 'envio') {
            $threshold = (float) setting('free_shipping_threshold', 0);
            $afterDiscount = $subtotal - $discount;
            $shipping = ($threshold > 0 && $afterDiscount >= $threshold) ? 0.0 : (float) setting('shipping_cost', 0);
        }

        return [
            'lines'          => $lines,
            'count'          => array_sum(array_column($lines, 'quantity')),
            'subtotal'       => $subtotal,
            'coupon'         => $coupon,
            'coupon_error'   => $couponError,
            'discount'       => $discount,
            'needs_shipping' => $needsShipping,
            'shipping'       => $shipping,
            'total'          => max(0, $subtotal - $discount + $shipping),
        ];
    }
}

/**
 * Validación y cálculo de cupones de descuento.
 */
final class Coupons
{
    /** @return array{0: ?array, 1: ?string} [cupón válido, mensaje de error] */
    public static function validate(string $code, float $subtotal, ?string $email = null, ?string $phone = null): array
    {
        $coupon = db()->fetch('SELECT * FROM coupons WHERE code = ? AND is_active = 1', [mb_strtoupper(trim($code))]);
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
        return [$coupon, null];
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

    /** ¿Hay un pedido "vivo" (no cancelado ni con pago rechazado) del mismo correo o celular? */
    private static function hasPriorOrder(string $email, string $phone): bool
    {
        $emailKey = self::normalizeEmail($email);
        $phoneKey = self::phoneKey($phone);
        $where = [];
        $params = [];
        if ($emailKey !== '' && str_contains($emailKey, '@')) {
            // Prefiltro en SQL por inicial y dominio; la comparación exacta se hace en PHP
            [$local, $domain] = explode('@', $emailKey, 2);
            $esc = fn (string $v) => addcslashes($v, '\%_');
            $domains = $domain === 'gmail.com' ? ['gmail.com', 'googlemail.com'] : [$domain];
            $parts = [];
            foreach ($domains as $d) {
                $parts[] = 'customer_email LIKE ?';
                $params[] = $esc(mb_substr($local, 0, 1)) . '%@' . $esc($d);
            }
            $where[] = '(' . implode(' OR ', $parts) . ')';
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

    public static function discountFor(array $coupon, float $subtotal): float
    {
        $value = (float) $coupon['discount_value'];
        $discount = $coupon['discount_type'] === 'percent' ? round($subtotal * $value / 100) : $value;
        return min($subtotal, max(0, $discount));
    }
}
