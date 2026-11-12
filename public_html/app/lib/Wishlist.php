<?php
/**
 * Favoritos. Con sesión iniciada se guardan en la tabla wishlist_items; los invitados
 * los guardan en $_SESSION['wishlist'] y se fusionan con su cuenta al iniciar sesión
 * (Auth::login() llama a mergeGuest() en todos los métodos de ingreso).
 */
final class Wishlist
{
    private const MAX_ITEMS = 200;

    private static function userId(): ?int
    {
        $user = auth_user();
        return $user ? (int) $user['id'] : null;
    }

    /** @return int[] ids de producto, el más reciente primero */
    public static function ids(): array
    {
        $uid = self::userId();
        if ($uid !== null) {
            return array_map('intval', array_column(
                db()->fetchAll('SELECT product_id FROM wishlist_items WHERE user_id = ? ORDER BY created_at DESC, id DESC', [$uid]),
                'product_id'
            ));
        }
        $ids = $_SESSION['wishlist'] ?? [];
        return is_array($ids) ? array_reverse(array_values(array_map('intval', $ids))) : [];
    }

    public static function has(int $productId): bool
    {
        return in_array($productId, self::ids(), true);
    }

    public static function count(): int
    {
        $uid = self::userId();
        if ($uid !== null) {
            return (int) db()->fetchColumn(
                'SELECT COUNT(*) FROM wishlist_items w JOIN products p ON p.id = w.product_id WHERE w.user_id = ? AND p.is_active = 1',
                [$uid]
            );
        }
        return count(self::ids());
    }

    /**
     * Agrega o quita un producto. Devuelve true si quedó en favoritos.
     * Lanza UserFacingException si el producto no existe o se superó el máximo.
     */
    public static function toggle(int $productId): bool
    {
        if (!Content::productById($productId)) {
            if (self::has($productId)) {
                self::remove($productId); // un producto desactivado se puede quitar
                return false;
            }
            throw new UserFacingException(__('El producto no está disponible.'));
        }
        if (self::has($productId)) {
            self::remove($productId);
            return false;
        }
        if (count(self::ids()) >= self::MAX_ITEMS) {
            throw new UserFacingException(__('Tu lista de favoritos está llena. Quita algunos productos para agregar otros.'));
        }
        $uid = self::userId();
        if ($uid !== null) {
            db()->query('INSERT IGNORE INTO wishlist_items (user_id, product_id, created_at) VALUES (?, ?, ?)', [$uid, $productId, now()]);
        } else {
            $ids = $_SESSION['wishlist'] ?? [];
            $ids[] = $productId;
            $_SESSION['wishlist'] = array_values(array_unique(array_map('intval', $ids)));
        }
        return true;
    }

    public static function remove(int $productId): void
    {
        $uid = self::userId();
        if ($uid !== null) {
            db()->delete('wishlist_items', 'user_id = :u AND product_id = :p', ['u' => $uid, 'p' => $productId]);
            return;
        }
        $_SESSION['wishlist'] = array_values(array_filter(
            array_map('intval', $_SESSION['wishlist'] ?? []),
            fn ($id) => $id !== $productId
        ));
    }

    /** Productos activos de la lista (precio efectivo), en el orden de la lista. */
    public static function products(): array
    {
        $ids = self::ids();
        if (!$ids) {
            return [];
        }
        $rows = array_column(Content::products(['ids' => $ids], self::MAX_ITEMS), null, 'id');
        $out = [];
        foreach ($ids as $id) {
            if (isset($rows[$id])) {
                $out[] = $rows[$id];
            }
        }
        return $out;
    }

    /** Pasa los favoritos de invitado (sesión) a la cuenta y vacía la lista de la sesión. */
    public static function mergeGuest(int $userId): int
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) ($_SESSION['wishlist'] ?? [])))));
        unset($_SESSION['wishlist']);
        if (!$ids) {
            return 0;
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $valid = array_map('intval', array_column(db()->fetchAll("SELECT id FROM products WHERE id IN ($placeholders)", $ids), 'id'));
        $added = 0;
        foreach ($valid as $pid) {
            $added += db()->query('INSERT IGNORE INTO wishlist_items (user_id, product_id, created_at) VALUES (?, ?, ?)', [$userId, $pid, now()])->rowCount();
        }
        return $added;
    }
}
