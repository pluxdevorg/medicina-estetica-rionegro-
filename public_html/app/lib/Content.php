<?php
/**
 * Consultas de contenido reutilizadas por varias páginas.
 */
final class Content
{
    /** Tratamientos activos. $audience: null (todos) | 'ella' | 'el' */
    public static function treatments(?string $audience = null, ?string $search = null, ?int $categoryId = null): array
    {
        $where = ['t.is_active = 1'];
        $params = [];
        if ($audience === 'ella') {
            $where[] = 't.for_women = 1';
        } elseif ($audience === 'el') {
            $where[] = 't.for_men = 1';
        }
        if ($categoryId) {
            $where[] = 't.category_id = :cat';
            $params['cat'] = $categoryId;
        }
        if ($search !== null && $search !== '') {
            $where[] = '(t.title LIKE :q1 OR t.card_title LIKE :q2 OR t.excerpt LIKE :q3 OR t.intro_html LIKE :q4'
                . ' OR t.title_en LIKE :q5 OR t.card_title_en LIKE :q6 OR t.excerpt_en LIKE :q7)';
            $like = '%' . $search . '%';
            $params += ['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like, 'q5' => $like, 'q6' => $like, 'q7' => $like];
        }
        return db()->fetchAll(
            'SELECT t.*, c.name AS category_name, c.name_en AS category_name_en, c.slug AS category_slug
             FROM treatments t LEFT JOIN treatment_categories c ON c.id = t.category_id
             WHERE ' . implode(' AND ', $where) . ' ORDER BY t.sort_order, t.title',
            $params
        );
    }

    public static function treatmentCategories(): array
    {
        return db()->fetchAll('SELECT * FROM treatment_categories WHERE is_active = 1 ORDER BY sort_order, name');
    }

    public static function treatmentBySlug(string $slug): ?array
    {
        return db()->fetch(
            'SELECT t.*, c.name AS category_name, c.name_en AS category_name_en, c.slug AS category_slug
             FROM treatments t LEFT JOIN treatment_categories c ON c.id = t.category_id
             WHERE t.slug = ? AND t.is_active = 1 AND t.has_page = 1',
            [$slug]
        );
    }

    /** Tratamientos relacionados (misma categoría) para la página de detalle. */
    public static function relatedTreatments(array $treatment, int $limit = 3): array
    {
        $rows = db()->fetchAll(
            'SELECT * FROM treatments WHERE is_active = 1 AND has_page = 1 AND id <> ? AND category_id = ? ORDER BY sort_order LIMIT ' . (int) $limit,
            [(int) $treatment['id'], (int) $treatment['category_id']]
        );
        return $rows;
    }

    /** Anterior / siguiente según el orden del portafolio. */
    public static function adjacentTreatments(array $treatment): array
    {
        $prev = db()->fetch(
            'SELECT slug, title, title_en FROM treatments WHERE is_active = 1 AND has_page = 1 AND (sort_order < ? OR (sort_order = ? AND id < ?)) ORDER BY sort_order DESC, id DESC LIMIT 1',
            [(int) $treatment['sort_order'], (int) $treatment['sort_order'], (int) $treatment['id']]
        );
        $next = db()->fetch(
            'SELECT slug, title, title_en FROM treatments WHERE is_active = 1 AND has_page = 1 AND (sort_order > ? OR (sort_order = ? AND id > ?)) ORDER BY sort_order, id LIMIT 1',
            [(int) $treatment['sort_order'], (int) $treatment['sort_order'], (int) $treatment['id']]
        );
        return [$prev, $next];
    }

    public static function team(): array
    {
        return db()->fetchAll('SELECT * FROM team_members WHERE is_active = 1 ORDER BY sort_order, id');
    }

    public static function testimonials(): array
    {
        return db()->fetchAll('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order, id');
    }

    public static function page(string $slug): ?array
    {
        return db()->fetch('SELECT * FROM pages WHERE slug = ? AND is_active = 1', [$slug]);
    }

    // ------------------------------------------------------------- Blog

    /** Artículos publicados (activos y con fecha ya cumplida); los destacados primero. */
    public static function posts(int $limit = 9, int $offset = 0, ?int $exclude = null): array
    {
        $params = ['now' => now()];
        $where = 'b.is_active = 1 AND b.published_at <= :now';
        if ($exclude) {
            $where .= ' AND b.id <> :ex';
            $params['ex'] = $exclude;
        }
        return db()->fetchAll(
            'SELECT b.*, t.slug AS treatment_slug, t.title AS treatment_title, t.title_en AS treatment_title_en
             FROM blog_posts b LEFT JOIN treatments t ON t.id = b.treatment_id AND t.is_active = 1 AND t.has_page = 1
             WHERE ' . $where . ' ORDER BY b.is_featured DESC, b.published_at DESC, b.id DESC
             LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset,
            $params
        );
    }

    public static function countPosts(): int
    {
        return (int) db()->fetchColumn('SELECT COUNT(*) FROM blog_posts WHERE is_active = 1 AND published_at <= ?', [now()]);
    }

    public static function postBySlug(string $slug): ?array
    {
        return db()->fetch(
            'SELECT b.*, t.slug AS treatment_slug, t.title AS treatment_title, t.title_en AS treatment_title_en
             FROM blog_posts b LEFT JOIN treatments t ON t.id = b.treatment_id AND t.is_active = 1 AND t.has_page = 1
             WHERE b.slug = ? AND b.is_active = 1 AND b.published_at <= ?',
            [$slug, now()]
        );
    }

    /** Artículos que hablan de un tratamiento (para enlazarlos desde su página). */
    public static function postsForTreatment(int $treatmentId, int $limit = 3): array
    {
        return db()->fetchAll(
            'SELECT * FROM blog_posts WHERE treatment_id = ? AND is_active = 1 AND published_at <= ? ORDER BY published_at DESC LIMIT ' . (int) $limit,
            [$treatmentId, now()]
        );
    }

    public static function searchPosts(string $search, int $limit = 12): array
    {
        $like = '%' . $search . '%';
        return db()->fetchAll(
            'SELECT * FROM blog_posts WHERE is_active = 1 AND published_at <= :now
             AND (title LIKE :q1 OR excerpt LIKE :q2 OR tag LIKE :q3 OR title_en LIKE :q4 OR excerpt_en LIKE :q5 OR tag_en LIKE :q6)
             ORDER BY published_at DESC LIMIT ' . (int) $limit,
            ['now' => now(), 'q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like, 'q5' => $like, 'q6' => $like]
        );
    }

    /** Minutos aproximados de lectura (200 palabras por minuto). */
    public static function readingMinutes(?string $html): int
    {
        $text = html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES, 'UTF-8');
        $words = count(preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY));
        return max(1, (int) round($words / 200));
    }

    // ------------------------------------------------------------- Tienda

    public static function productCategories(bool $withCounts = false, ?string $type = null): array
    {
        if ($withCounts && in_array($type, ['servicio', 'fisico'], true)) {
            return db()->fetchAll(
                'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1 AND p.product_type = :t) AS product_count
                 FROM product_categories c
                 WHERE c.is_active = 1
                   AND EXISTS (SELECT 1 FROM products p2 WHERE p2.category_id = c.id AND p2.is_active = 1 AND p2.product_type = :t2)
                 ORDER BY c.sort_order, c.name',
                ['t' => $type, 't2' => $type]
            );
        }
        if (!$withCounts) {
            return db()->fetchAll('SELECT * FROM product_categories WHERE is_active = 1 ORDER BY sort_order, name');
        }
        return db()->fetchAll(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
             FROM product_categories c WHERE c.is_active = 1 ORDER BY c.sort_order, c.name'
        );
    }

    public static function products(array $filters = [], int $limit = 24, int $offset = 0): array
    {
        [$where, $params] = self::productFilters($filters);
        $order = match ($filters['sort'] ?? '') {
            'precio-asc'  => 'p.price ASC',
            'precio-desc' => 'p.price DESC',
            'nuevos'      => 'p.created_at DESC',
            'nombre'      => 'p.name ASC',
            default       => 'p.is_featured DESC, p.sort_order ASC, p.created_at DESC',
        };
        return db()->fetchAll(
            'SELECT p.*, c.name AS category_name, c.name_en AS category_name_en, c.slug AS category_slug
             FROM products p LEFT JOIN product_categories c ON c.id = p.category_id
             WHERE ' . $where . ' ORDER BY ' . $order . ' LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset,
            $params
        );
    }

    public static function countProducts(array $filters = []): int
    {
        [$where, $params] = self::productFilters($filters);
        return (int) db()->fetchColumn('SELECT COUNT(*) FROM products p WHERE ' . $where, $params);
    }

    private static function productFilters(array $filters): array
    {
        $where = ['p.is_active = 1'];
        $params = [];
        if (!empty($filters['category_id'])) {
            $where[] = 'p.category_id = :cat';
            $params['cat'] = (int) $filters['category_id'];
        }
        if (!empty($filters['type']) && in_array($filters['type'], ['servicio', 'fisico'], true)) {
            $where[] = 'p.product_type = :ptype';
            $params['ptype'] = $filters['type'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(p.name LIKE :q1 OR p.short_description LIKE :q2 OR p.brand LIKE :q3 OR p.sku LIKE :q4 OR p.name_en LIKE :q5 OR p.short_description_en LIKE :q6)';
            $like = '%' . $filters['q'] . '%';
            $params += ['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like, 'q5' => $like, 'q6' => $like];
        }
        if (!empty($filters['featured'])) {
            $where[] = 'p.is_featured = 1';
        }
        if (!empty($filters['exclude'])) {
            // Un id o una lista de ids
            $names = [];
            foreach (array_values(array_unique(array_map('intval', (array) $filters['exclude']))) as $i => $id) {
                $names[] = ':ex' . $i;
                $params['ex' . $i] = $id;
            }
            $where[] = 'p.id NOT IN (' . implode(', ', $names) . ')';
        }
        return [implode(' AND ', $where), $params];
    }

    public static function productBySlug(string $slug): ?array
    {
        return db()->fetch(
            'SELECT p.*, c.name AS category_name, c.name_en AS category_name_en, c.slug AS category_slug
             FROM products p LEFT JOIN product_categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.is_active = 1',
            [$slug]
        );
    }

    public static function productImages(array $product): array
    {
        $images = [];
        if ($product['image']) {
            $images[] = $product['image'];
        }
        foreach (db()->fetchAll('SELECT path FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [(int) $product['id']]) as $row) {
            $images[] = $row['path'];
        }
        return array_values(array_unique($images));
    }

    /** Precio tachado y porcentaje de ahorro si aplica. */
    public static function discountPercent(array $product): int
    {
        $compare = (float) ($product['compare_price'] ?? 0);
        $price = (float) $product['price'];
        return ($compare > $price && $compare > 0) ? (int) round(100 - $price * 100 / $compare) : 0;
    }

    public static function inStock(array $product): bool
    {
        return !(int) $product['manage_stock'] || (int) $product['stock'] > 0;
    }
}
