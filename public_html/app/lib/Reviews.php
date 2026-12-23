<?php
/**
 * Reseñas de productos: solo clientes con sesión, una por producto, moderadas.
 * Verificada = el cliente tiene un pedido con pago aprobado que incluye el producto.
 * Ajustes: reviews_enabled ('1'), reviews_require_purchase ('1'), reviews_auto_approve ('0').
 * Después de cambiar el estado de una reseña se recalculan products.rating_avg / rating_count.
 */
final class Reviews
{
    public const STATUSES = ['pendiente' => 'Pendiente', 'aprobada' => 'Aprobada', 'rechazada' => 'Rechazada'];

    private const MAX_PER_USER_DAY = 5;   // reseñas por cliente en 24 h
    private const MAX_PER_IP_HOUR = 10;   // reseñas por IP en 1 h
    private const MAX_LINKS = 0;          // enlaces permitidos en el comentario (spam)

    public static function enabled(): bool
    {
        return setting('reviews_enabled', '1') === '1';
    }

    /** Reseñas aprobadas de un producto (más recientes primero). */
    public static function forProduct(int $productId, int $limit = 10, int $offset = 0): array
    {
        return db()->fetchAll(
            "SELECT id, product_id, author_name, rating, title, comment, is_verified, admin_reply, created_at, approved_at
             FROM product_reviews WHERE product_id = ? AND status = 'aprobada'
             ORDER BY COALESCE(approved_at, created_at) DESC, id DESC LIMIT " . max(1, $limit) . ' OFFSET ' . max(0, $offset),
            [$productId]
        );
    }

    /** ['avg' => float, 'count' => int, 'dist' => [5 => n, 4 => n, 3 => n, 2 => n, 1 => n]] */
    public static function summary(array $product): array
    {
        $dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach (db()->fetchAll(
            "SELECT rating, COUNT(*) AS n FROM product_reviews WHERE product_id = ? AND status = 'aprobada' GROUP BY rating",
            [(int) $product['id']]
        ) as $row) {
            $dist[(int) $row['rating']] = (int) $row['n'];
        }
        return [
            'avg' => round((float) ($product['rating_avg'] ?? 0), 1),
            'count' => (int) ($product['rating_count'] ?? array_sum($dist)),
            'dist' => $dist,
        ];
    }

    /** ¿Compró el producto? (pedido de su cuenta, o con su correo verificado, con pago aprobado) */
    public static function hasPurchased(array $user, int $productId): bool
    {
        $sql = "SELECT COUNT(*) FROM order_items oi JOIN orders o ON o.id = oi.order_id
                WHERE oi.product_id IN (SELECT id FROM products WHERE id = ? OR parent_id = ?) AND o.payment_status = 'aprobado' AND (o.user_id = ?";
        $params = [$productId, $productId, (int) $user['id']];
        if (!empty($user['email_verified_at'])) {
            $sql .= ' OR o.customer_email = ?';
            $params[] = mb_strtolower((string) $user['email']);
        }
        return (int) db()->fetchColumn($sql . ')', $params) > 0;
    }

    /** Reseña del cliente para un producto (cualquier estado) o null. */
    public static function userReview(int $userId, int $productId): ?array
    {
        return db()->fetch('SELECT * FROM product_reviews WHERE product_id = ? AND user_id = ?', [$productId, $userId]);
    }

    /** @return array{0: bool, 1: ?string} [puede opinar, motivo si no] */
    public static function canReview(?array $user, int $productId): array
    {
        if (!self::enabled()) {
            return [false, __('Las opiniones de productos no están disponibles por ahora.')];
        }
        if (!$user) {
            return [false, __('Inicia sesión para dejar tu opinión.')];
        }
        if (($user['role'] ?? '') !== 'customer') {
            return [false, __('Las opiniones son solo para clientes.')];
        }
        if (self::userReview((int) $user['id'], $productId)) {
            return [false, __('Ya dejaste tu opinión sobre este producto. ¡Gracias!')];
        }
        if (setting('reviews_require_purchase', '1') === '1' && !self::hasPurchased($user, $productId)) {
            return [false, __('Solo pueden opinar quienes compraron este producto.')];
        }
        return [true, null];
    }

    /** "Natalia Elejalde" → "Natalia E." */
    public static function authorName(string $name): string
    {
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY);
        if (!$parts) {
            return __('Cliente');
        }
        $out = mb_convert_case(mb_strtolower($parts[0]), MB_CASE_TITLE);
        if (isset($parts[1])) {
            $out .= ' ' . mb_strtoupper(mb_substr($parts[1], 0, 1)) . '.';
        }
        return mb_substr($out, 0, 150);
    }

    /**
     * Guarda una reseña. Valida permisos, contenido y límites anti-abuso.
     * @return array{ok: bool, message: string, status: ?string, id: ?int}
     */
    public static function submit(?array $user, int $productId, int $rating, string $title, string $comment): array
    {
        $fail = fn (string $m) => ['ok' => false, 'message' => $m, 'status' => null, 'id' => null];
        [$can, $reason] = self::canReview($user, $productId);
        if (!$can) {
            return $fail((string) $reason);
        }
        if (!Content::productById($productId)) {
            return $fail(__('El producto no está disponible.'));
        }
        $title = trim(preg_replace('/\s+/u', ' ', strip_tags($title)));
        $comment = trim(preg_replace("/[ \t]+/u", ' ', strip_tags($comment)));
        $comment = preg_replace("/\n{3,}/", "\n\n", str_replace("\r", '', $comment));
        if ($rating < 1 || $rating > 5) {
            return $fail(__('Elige una calificación de 1 a 5 estrellas.'));
        }
        if (mb_strlen($comment) < 10) {
            return $fail(__('Cuéntanos un poco más: escribe al menos 10 caracteres.'));
        }
        if (mb_strlen($comment) > 2000 || mb_strlen($title) > 150) {
            return $fail(__('Tu opinión es muy larga. Resúmela un poco (máximo 2.000 caracteres).'));
        }
        if (preg_match_all('#(https?://|www\.)#i', $title . ' ' . $comment) > self::MAX_LINKS) {
            return $fail(__('Tu opinión no puede incluir enlaces.'));
        }
        $recentByUser = (int) db()->fetchColumn(
            'SELECT COUNT(*) FROM product_reviews WHERE user_id = ? AND created_at > ?',
            [(int) $user['id'], date('Y-m-d H:i:s', time() - 86400)]
        );
        $recentByIp = (int) db()->fetchColumn(
            'SELECT COUNT(*) FROM product_reviews WHERE ip = ? AND created_at > ?',
            [client_ip(), date('Y-m-d H:i:s', time() - 3600)]
        );
        if ($recentByUser >= self::MAX_PER_USER_DAY || $recentByIp >= self::MAX_PER_IP_HOUR) {
            return $fail(__('Has enviado varias opiniones seguidas. Inténtalo de nuevo más tarde.'));
        }

        $approved = setting('reviews_auto_approve', '0') === '1';
        try {
            $id = db()->insert('product_reviews', [
                'product_id' => $productId,
                'user_id' => (int) $user['id'],
                'author_name' => self::authorName((string) $user['name']),
                'rating' => $rating,
                'title' => $title !== '' ? $title : null,
                'comment' => $comment,
                'status' => $approved ? 'aprobada' : 'pendiente',
                'is_verified' => self::hasPurchased($user, $productId) ? 1 : 0,
                'ip' => client_ip(),
                'created_at' => now(),
                'approved_at' => $approved ? now() : null,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return $fail(__('Ya dejaste tu opinión sobre este producto. ¡Gracias!'));
            }
            throw $e;
        }
        if ($approved) {
            self::recalculate($productId);
        }
        return [
            'ok' => true,
            'message' => $approved ? __('¡Gracias! Tu opinión ya está publicada.') : __('¡Gracias! Publicaremos tu opinión cuando la revisemos.'),
            'status' => $approved ? 'aprobada' : 'pendiente',
            'id' => $id,
        ];
    }

    /** Cambia el estado de una reseña (moderación) y recalcula el promedio del producto. */
    public static function setStatus(int $id, string $status): bool
    {
        if (!isset(self::STATUSES[$status])) {
            return false;
        }
        $review = db()->fetch('SELECT id, product_id, status, approved_at FROM product_reviews WHERE id = ?', [$id]);
        if (!$review) {
            return false;
        }
        db()->update('product_reviews', [
            'status' => $status,
            'approved_at' => $status === 'aprobada' ? ($review['approved_at'] ?: now()) : null,
        ], 'id = :id', ['id' => $id]);
        self::recalculate((int) $review['product_id']);
        return true;
    }

    /** Respuesta pública del consultorio (null o '' la quita). */
    public static function reply(int $id, ?string $text): bool
    {
        $text = trim((string) $text);
        return db()->update('product_reviews', ['admin_reply' => $text !== '' ? mb_substr($text, 0, 2000) : null], 'id = :id', ['id' => $id]) > 0;
    }

    /** Elimina una reseña y recalcula el promedio. */
    public static function delete(int $id): bool
    {
        $productId = db()->fetchColumn('SELECT product_id FROM product_reviews WHERE id = ?', [$id]);
        if ($productId === null) {
            return false;
        }
        db()->delete('product_reviews', 'id = :id', ['id' => $id]);
        self::recalculate((int) $productId);
        return true;
    }

    /** Recalcula rating_avg y rating_count del producto con las reseñas aprobadas. */
    public static function recalculate(int $productId): void
    {
        $row = db()->fetch(
            "SELECT COUNT(*) AS n, COALESCE(AVG(rating), 0) AS avg_rating FROM product_reviews WHERE product_id = ? AND status = 'aprobada'",
            [$productId]
        );
        db()->update('products', [
            'rating_avg' => round((float) $row['avg_rating'], 2),
            'rating_count' => (int) $row['n'],
        ], 'id = :id', ['id' => $productId]);
    }

    public static function pendingCount(): int
    {
        return (int) db()->fetchColumn("SELECT COUNT(*) FROM product_reviews WHERE status = 'pendiente'");
    }
}
