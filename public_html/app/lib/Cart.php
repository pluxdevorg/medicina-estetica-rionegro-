<?php
/**
 * Carrito de compras guardado en la sesión.
 * Los precios SIEMPRE se recalculan desde la base de datos (precio efectivo con
 * Content::priced()), nunca se confía en precios enviados por el navegador.
 * Los cupones están en Coupons.php y los envíos en Shipping.php.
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
        return Content::productById($id);
    }

    /**
     * Detalle completo: líneas, subtotal, descuento, envío y total.
     * $deliveryMethod: 'envio' | 'recoger'.
     * $destination: ['department' => ..., 'city' => ...] (nombres o códigos); null = el de la sesión
     * (Shipping::destination(): lo elegido en el cotizador o la ciudad del perfil).
     */
    public static function summary(string $deliveryMethod = 'envio', ?array $destination = null): array
    {
        $lines = [];
        $subtotal = 0.0;
        $savings = 0.0;
        $weight = 0;
        $needsShipping = false;
        $items = self::items();

        if ($items) {
            $ids = array_map('intval', array_keys($items));
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $products = Content::pricedAll(db()->fetchAll("SELECT * FROM products WHERE is_active = 1 AND id IN ($placeholders)", $ids));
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
                if ($product['on_sale']) {
                    $savings += ((float) $product['base_price'] - (float) $product['price']) * $qty;
                }
                if ($product['product_type'] === 'fisico') {
                    $needsShipping = true;
                    $weight += max(0, (int) ($product['weight_grams'] ?? 0)) * $qty;
                }
                $lines[] = ['product' => $product, 'quantity' => $qty, 'line_total' => $lineTotal];
            }
        }

        $coupon = null;
        $discount = 0.0;
        $couponError = null;
        if (!empty($_SESSION['coupon'])) {
            [$coupon, $couponError] = Coupons::validate($_SESSION['coupon'], $subtotal, auth_user()['email'] ?? null, auth_user()['phone'] ?? null, $lines);
            if ($coupon) {
                $discount = Coupons::discountFor($coupon, $subtotal, $lines);
            } else {
                unset($_SESSION['coupon']);
            }
        }
        $freeShippingCoupon = Coupons::isFreeShipping($coupon);

        $destination = $destination ?? Shipping::destination();
        $afterDiscount = $subtotal - $discount;
        $quote = null;
        $shipping = 0.0;
        $known = true;
        if ($needsShipping) {
            $quote = Shipping::quote($destination['department'] ?? null, $destination['city'] ?? null, $afterDiscount, $weight);
            // El cupón de envío gratis no aplica en zonas marcadas "nunca gratis" (difícil acceso)
            if ($freeShippingCoupon && $quote['known'] && !$quote['never_free']) {
                $quote['cost'] = 0.0;
                $quote['free'] = true;
                $quote['missing_for_free'] = 0.0;
            }
            if ($deliveryMethod === 'envio') {
                $known = $quote['known'];
                $shipping = $known ? (float) $quote['cost'] : 0.0;
            }
        }

        // Barra de "envío gratis": umbral de la zona si ya se conoce; si no, el de Ajustes
        $progress = null;
        if ($needsShipping && !$freeShippingCoupon) {
            $threshold = $quote && $quote['known'] ? (float) ($quote['free_from'] ?? 0) : (float) setting('free_shipping_threshold', 0);
            if ($threshold > 0) {
                $missing = max(0.0, $threshold - $afterDiscount);
                $progress = [
                    'threshold' => $threshold,
                    'missing' => $missing,
                    'percent' => (int) min(100, floor($afterDiscount * 100 / $threshold)),
                ];
            }
        }

        return [
            'lines'                  => $lines,
            'count'                  => array_sum(array_column($lines, 'quantity')),
            'subtotal'               => $subtotal,
            'coupon'                 => $coupon,
            'coupon_error'           => $couponError,
            'discount'               => $discount,
            'free_shipping_coupon'   => $freeShippingCoupon,
            // true cuando hay cupón de envío gratis pero la zona del destino no lo admite
            'free_shipping_blocked'  => $freeShippingCoupon && $deliveryMethod === 'envio' && $quote !== null && $quote['known'] && $quote['never_free'],
            'needs_shipping'         => $needsShipping,
            'delivery'               => $deliveryMethod,
            'destination'            => $destination,
            'shipping_known'         => $known,
            'shipping_quote'         => $quote,
            'shipping'               => $shipping,
            'weight'                 => $weight,
            'free_shipping_progress' => $progress,
            'savings'                => $savings,
            'total'                  => max(0, $subtotal - $discount + $shipping),
        ];
    }
}
