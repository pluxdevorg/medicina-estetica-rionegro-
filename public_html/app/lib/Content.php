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

    /**
     * Temas de la galería: cada tarjeta abre /servicios-medicina-estetica-rionegro/?tema=clave con todos sus tratamientos.
     * Entran los de la lista (en ese orden), los de la categoría y los de las zonas del mapa corporal indicadas,
     * así que un tratamiento nuevo de esa categoría o zona aparece solo.
     */
    public const THEMES = [
        'antiarrugas' => ['title' => 'Tratamientos antiarrugas', 'slugs' => ['toxina-botulinica-botox', 'tratamientos-de-tercio-superior-o-frente', 'acido-hialuronico-rionegro',
            'relleno-surco-nasogeniano', 'bioestimuladores-de-colageno', 'radiesse', 'sculptra', 'harmonyca-lidocaine', 'rejuvenecimiento-facial-con-hilos', 'lifting-facial-no-invasivo',
            'liftera-2-hifu', 'redtouch-deka-675-nm', 'tratamientos-con-laser-co2', 'tratamiento-antiedad', 'mesoterapia-facial', 'tratamiento-de-parpados-caidos-o-blefarotopsis',
            'tratamientos-para-cuello', 'tratamientos-para-escote', 'endolifting-rionegro']],
        'piel' => ['title' => 'Tratamientos para cuidar tu piel', 'category' => 'piel', 'slugs' => ['limpieza-facial-rionegro-klow', 'limpieza-facial-inpure', 'skin-luminous', 'peeling',
            'tratamientos-de-acne', 'tratamiento-de-hiperopigmentacion-o-manchas', 'tratamiento-de-rojez-facial-o-rosacea', 'tratamientos-de-cicatrices', 'redtouch-deka-675-nm',
            'tratamientos-con-laser-co2', 'armonizacion-facial-2', 'luz-pulsada-intensa-ipl', 'mesoterapia-facial', 'tratamiento-de-aranitas-faciales', 'retiro-de-lesiones-cutaneas']],
        'gluteos' => ['title' => 'Tratamientos para glúteos', 'zones' => [12], 'slugs' => ['tratamientos-para-gluteos', 'tratamiento-de-tonificacion-muscular', 'tratamiento-para-celulitis', 'tratamientos-para-flacidez']],
        'colageno' => ['title' => 'Tratamientos de colágeno', 'slugs' => ['rejuvenecimiento-facial-con-hilos', 'bioestimuladores-de-colageno', 'radiesse', 'sculptra', 'harmonyca-lidocaine',
            'lifting-facial-no-invasivo', 'liftera-2-hifu', 'endolifting-rionegro', 'redtouch-deka-675-nm', 'tratamientos-para-flacidez']],
        'capilares' => ['title' => 'Tratamientos capilares', 'category' => 'capilares', 'slugs' => []],
        'reduccion' => ['title' => 'Tratamientos de reducción', 'zones' => [5, 8], 'slugs' => ['lipo-ai-laserlipolisis', 'laser-lipolisis-rionegro-antioquia', 'tratamientos-de-reduccion-y-moldeamiento-corporal',
            'tratamiento-de-enzimas-recombinandes', 'tratamietos-de-papada', 'tratamiento-para-celulitis', 'tratamiento-de-tonificacion-muscular']],
    ];

    /**
     * Tratamientos que ya cambiaron de dirección: anterior => actual. Los cambios que se hacen en el panel
     * se guardan solos en el ajuste 'moved_slugs' (rememberSlug), así ningún enlace viejo se pierde.
     */
    private const MOVED_SLUGS = [
        'armonizacion-facial' => 'armonizacion-facial-rionegro',
        'laser-lipolisis-rionegro' => 'laser-lipolisis-rionegro-antioquia',
        'clean-skin-pro' => 'limpieza-facial-rionegro-klow',
        'laser-diodo-depilacion-alta-potencia' => 'laser-diodo-depilacion-rionegro',
        'tratamietos-de-papada' => 'tratamietos-de-papada-rionegro',
        'radiesse' => 'radiesse-rionegro-hidroxiapatita-calcica',
        'sculptra' => 'sculptra-acido-polilactico-rionegro',
        'harmonyca-lidocaine' => 'harmonyca-rionegro',
    ];

    /** Dirección actual de un tratamiento a partir de una anterior. $active: direcciones que existen hoy. */
    public static function movedSlug(string $slug, array $active): ?string
    {
        $saved = json_decode((string) setting('moved_slugs', ''), true);
        $map = (is_array($saved) ? $saved : []) + self::MOVED_SLUGS;
        for ($i = 0; $i < 20 && isset($map[$slug]); $i++) { // El tope evita dar vueltas si dos direcciones se intercambian
            $slug = (string) $map[$slug];
            if (in_array($slug, $active, true)) {
                return $slug;
            }
        }
        return null;
    }

    /** Guarda la dirección anterior de un tratamiento cuando se cambia en el panel. */
    public static function rememberSlug(string $old, string $new): void
    {
        $saved = json_decode((string) setting('moved_slugs', ''), true);
        $saved = is_array($saved) ? $saved : [];
        unset($saved[$new]);
        $saved[$old] = $new;
        save_setting('moved_slugs', json_encode($saved));
    }

    /** Tratamientos activos de un tema de la galería, en el orden de su lista. */
    public static function themeTreatments(string $theme): array
    {
        $t = self::THEMES[$theme];
        $all = self::treatments();
        $active = array_column($all, 'slug');
        $place = [];
        foreach ($t['slugs'] as $i => $slug) {
            $place[in_array($slug, $active, true) ? $slug : (self::movedSlug($slug, $active) ?? $slug)] ??= $i;
        }
        $rows = array_filter($all, fn ($r) => isset($place[$r['slug']])
            || (isset($t['category']) && $r['category_slug'] === $t['category'])
            || array_intersect($t['zones'] ?? [], array_map('intval', explode(',', (string) $r['body_zones']))));
        usort($rows, fn ($a, $b) => ($place[$a['slug']] ?? 999) <=> ($place[$b['slug']] ?? 999)); // usort conserva el orden de los empates
        return $rows;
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
        if ($slug === self::VIP_TERMS) {
            return self::vipTerms();
        }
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
                'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1 AND p.parent_id IS NULL AND p.product_type = :t) AS product_count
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
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1 AND p.parent_id IS NULL) AS product_count
             FROM product_categories c WHERE c.is_active = 1 ORDER BY c.sort_order, c.name'
        );
    }

    /**
     * Precio efectivo de un producto (regla de oro: TODA fila de producto que llega a la tienda pasa por aquí).
     * Deja 'price' = precio a cobrar, 'compare_price' = precio tachado a mostrar (o null) y agrega
     * 'base_price' (precio normal), 'on_sale' (oferta programada activa) y 'sale_ends_at' (solo si está activa).
     * Es idempotente: una fila ya procesada se devuelve igual.
     */
    public static function priced(array $row): array
    {
        if (!array_key_exists('price', $row) || array_key_exists('base_price', $row)) {
            return $row;
        }
        $base = (float) $row['price'];
        $sale = $row['sale_price'] ?? null;
        $now = now();
        $active = $sale !== null && $sale !== ''
            && (float) $sale >= 0 && (float) $sale < $base
            && (empty($row['sale_starts_at']) || $row['sale_starts_at'] <= $now)
            && (empty($row['sale_ends_at']) || $row['sale_ends_at'] >= $now);
        $compare = isset($row['compare_price']) && $row['compare_price'] !== '' ? (float) $row['compare_price'] : null;

        $row['base_price'] = $base;
        $row['on_sale'] = $active;
        if ($active) {
            $row['price'] = (float) $sale;
            // Se tacha el mayor entre el precio normal y el "precio antes" permanente
            $row['compare_price'] = max($base, (float) $compare);
            $row['sale_ends_at'] = $row['sale_ends_at'] ?: null;
        } else {
            $row['price'] = $base;
            $row['compare_price'] = ($compare !== null && $compare > $base) ? $compare : null;
            $row['sale_ends_at'] = null;
        }
        return $row;
    }

    /** Aplica priced() a una lista de filas. */
    public static function pricedAll(array $rows): array
    {
        return array_map([self::class, 'priced'], $rows);
    }

    /** Condición SQL "la oferta programada está activa ahora" (alias de tabla configurable). */
    public static function saleActiveSql(string $a = 'p'): string
    {
        $now = db()->pdo()->quote(now());
        return "($a.sale_price IS NOT NULL AND $a.sale_price < $a.price"
            . " AND ($a.sale_starts_at IS NULL OR $a.sale_starts_at <= $now)"
            . " AND ($a.sale_ends_at IS NULL OR $a.sale_ends_at >= $now))";
    }

    /** Expresión SQL del precio efectivo (para ordenar y filtrar por precio). */
    public static function effectivePriceSql(string $a = 'p'): string
    {
        return '(CASE WHEN ' . self::saleActiveSql($a) . " THEN $a.sale_price ELSE $a.price END)";
    }

    /** Precio con el que un servicio aparece en el catálogo: el menor entre sus opciones de 1 sesión (ordenar y filtrar). */
    public static function listPriceSql(string $a = 'p'): string
    {
        $price = self::effectivePriceSql($a);
        return "LEAST($price, COALESCE((SELECT MIN(v.price) FROM products v WHERE v.parent_id = $a.id AND v.is_active = 1 AND v.sessions = 1), $price))";
    }

    /**
     * Productos activos con precio efectivo (los paquetes y opciones de un servicio no salen sueltos: ver Variants).
     * Filtros: category_id, treatment_id, type ('servicio'|'fisico'), q, featured, exclude (id o lista), ids (lista),
     * on_sale, in_stock, brand, price_min, price_max (sobre el precio efectivo).
     * sort: precio-asc | precio-desc | nuevos | nombre | vendidos | valorados | ofertas | (vacío = destacados)
     */
    public static function products(array $filters = [], int $limit = 24, int $offset = 0): array
    {
        [$where, $params] = self::productFilters($filters);
        $price = self::effectivePriceSql('p');
        $listPrice = self::listPriceSql('p');
        $sort = (string) ($filters['sort'] ?? '');
        $order = match ($sort) {
            'precio-asc'  => "$listPrice ASC, p.id DESC",
            'precio-desc' => "$listPrice DESC, p.id DESC",
            'nuevos'      => 'p.created_at DESC, p.id DESC',
            'nombre'      => 'p.name ASC',
            'vendidos'    => 'sold DESC, p.is_featured DESC, p.sort_order ASC',
            'valorados'   => 'p.rating_avg DESC, p.rating_count DESC, p.sort_order ASC',
            'ofertas'     => "on_sale_now DESC, (p.price - $price) / GREATEST(p.price, 1) DESC, p.sort_order ASC",
            default       => 'p.is_featured DESC, p.sort_order ASC, p.created_at DESC',
        };
        $extra = $join = '';
        if ($sort === 'vendidos') {
            // Unidades vendidas en pedidos que no se cancelaron ni tuvieron el pago rechazado
            // Se suma una vez para toda la lista (los paquetes cuentan para su servicio), no una vez por producto
            $extra = ', COALESCE(s.sold, 0) AS sold';
            $join = " LEFT JOIN (SELECT COALESCE(v.parent_id, oi.product_id) AS pid, SUM(oi.quantity) AS sold
                                 FROM order_items oi JOIN orders o ON o.id = oi.order_id LEFT JOIN products v ON v.id = oi.product_id
                                 WHERE o.status <> 'cancelado' AND o.payment_status <> 'rechazado' GROUP BY pid) s ON s.pid = p.id";
        } elseif ($sort === 'ofertas') {
            $extra = ', ' . self::saleActiveSql('p') . ' AS on_sale_now';
        }
        $rows = db()->fetchAll(
            'SELECT p.*, c.name AS category_name, c.name_en AS category_name_en, c.slug AS category_slug, ' . Variants::listColumns('p') . $extra . '
             FROM products p LEFT JOIN product_categories c ON c.id = p.category_id' . $join . '
             WHERE ' . $where . ' ORDER BY ' . $order . ' LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset,
            $params
        );
        return self::pricedAll($rows);
    }

    public static function countProducts(array $filters = []): int
    {
        [$where, $params] = self::productFilters($filters);
        return (int) db()->fetchColumn('SELECT COUNT(*) FROM products p WHERE ' . $where, $params);
    }

    private static function productFilters(array $filters): array
    {
        $where = ['p.is_active = 1', 'p.parent_id IS NULL'];
        $params = [];
        if (!empty($filters['treatment_id'])) {
            $where[] = 'p.treatment_id = :treat';
            $params['treat'] = (int) $filters['treatment_id'];
        }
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
        if (array_key_exists('ids', $filters) && $filters['ids'] !== null) {
            $ids = array_values(array_unique(array_filter(array_map('intval', (array) $filters['ids']))));
            if (!$ids) {
                $where[] = '1 = 0'; // lista vacía: ningún producto
            } else {
                $names = [];
                foreach ($ids as $i => $id) {
                    $names[] = ':id' . $i;
                    $params['id' . $i] = $id;
                }
                $where[] = 'p.id IN (' . implode(', ', $names) . ')';
            }
        }
        if (!empty($filters['on_sale'])) {
            $where[] = self::saleActiveSql('p');
        }
        if (!empty($filters['in_stock'])) {
            $where[] = '(p.manage_stock = 0 OR p.stock > 0)';
        }
        if (isset($filters['brand']) && trim((string) $filters['brand']) !== '') {
            $where[] = 'p.brand = :brand';
            $params['brand'] = trim((string) $filters['brand']);
        }
        if (isset($filters['price_min']) && is_numeric($filters['price_min'])) {
            $where[] = self::listPriceSql('p') . ' >= :pmin';
            $params['pmin'] = (float) $filters['price_min'];
        }
        if (isset($filters['price_max']) && is_numeric($filters['price_max'])) {
            $where[] = self::listPriceSql('p') . ' <= :pmax';
            $params['pmax'] = (float) $filters['price_max'];
        }
        return [implode(' AND ', $where), $params];
    }

    public static function productBySlug(string $slug): ?array
    {
        $row = db()->fetch(
            'SELECT p.*, c.name AS category_name, c.name_en AS category_name_en, c.slug AS category_slug
             FROM products p LEFT JOIN product_categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.is_active = 1',
            [$slug]
        );
        return $row ? self::priced($row) : null;
    }

    /** Un producto activo por id (con precio efectivo) o null. No incluye paquetes u opciones sueltos. */
    public static function productById(int $id): ?array
    {
        $row = db()->fetch('SELECT * FROM products WHERE id = ? AND is_active = 1 AND parent_id IS NULL', [$id]);
        return $row ? self::priced($row) : null;
    }

    /**
     * Productos que SÍ se pueden comprar en línea (incluye paquetes y opciones), con precio efectivo y el nombre
     * completo para el carrito. Un paquete depende de su servicio: si se oculta o pasa a WhatsApp, deja de venderse.
     */
    public static function sellable(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $rows = db()->fetchAll(
            "SELECT p.* FROM products p LEFT JOIN products s ON s.id = p.parent_id
             WHERE p.id IN ($in) AND p.is_active = 1 AND COALESCE(s.is_active, 1) = 1 AND COALESCE(s.sale_mode, p.sale_mode) = 'linea'",
            $ids
        );
        return array_map(fn ($r) => Variants::forCart(self::priced($r)), $rows);
    }

    /** Productos vinculados a un tratamiento (para su página), con precio efectivo. */
    public static function productsForTreatment(int $treatmentId, int $limit = 4): array
    {
        return self::products(['treatment_id' => $treatmentId], $limit);
    }

    /** Referencia del producto que alimenta la sección "Tarjeta VIP" (precio, texto y foto se editan en el panel → Servicios). */
    public const VIP_SKU = 'TARJETA-VIP';

    /** Página (panel → Páginas) con los términos de la Tarjeta VIP; el enlace sale solo si está publicada. */
    public const VIP_TERMS = 'terminos-tarjeta-vip';

    /**
     * La Tarjeta VIP (con precio efectivo y textos completos) o null si la tienda o la tarjeta están ocultas.
     * $preview = true la devuelve aunque esté oculta (vista previa del panel).
     */
    public static function vipCard(bool $preview = false): ?array
    {
        if (!$preview && setting('shop_enabled', '1') !== '1') {
            return null;
        }
        $row = db()->fetch('SELECT * FROM products WHERE sku = ? AND parent_id IS NULL' . ($preview ? '' : ' AND is_active = 1'), [self::VIP_SKU]);
        if (!$row) {
            return null;
        }
        $row = self::priced($row);
        foreach (['short_description', 'description_html', 'meta_description'] as $field) {
            foreach ([$field, $field . '_en'] as $key) {
                $row[$key] = self::vipText($row[$key] ?? null, (float) $row['price']);
            }
        }
        return $row;
    }

    /** Términos de la Tarjeta VIP con el precio y el saldo vigentes. $preview = true aunque estén ocultos. */
    public static function vipTerms(bool $preview = false): ?array
    {
        $page = db()->fetch('SELECT * FROM pages WHERE slug = ?' . ($preview ? '' : ' AND is_active = 1'), [self::VIP_TERMS]);
        if (!$page) {
            return null;
        }
        foreach (['content_html', 'content_html_en', 'meta_description', 'meta_description_en'] as $key) {
            $page[$key] = self::vipText($page[$key] ?? null);
        }
        return $page;
    }

    /** Escribe el precio y el saldo donde el texto dice {precio} y {saldo}: se cambian una vez y quedan iguales en todas partes. */
    public static function vipText(?string $text, ?float $price = null): ?string
    {
        if ($text === null || !str_contains($text, '{')) {
            return $text;
        }
        if ($price === null) {
            $row = db()->fetch('SELECT * FROM products WHERE sku = ? AND parent_id IS NULL', [self::VIP_SKU]);
            $price = $row ? (float) self::priced($row)['price'] : 0.0;
        }
        return strtr($text, ['{precio}' => money($price), '{saldo}' => money((float) setting('vip_balance', 0))]);
    }

    /** Pasos de "Cómo obtenerla" escritos en el panel: [['título', 'texto'], …]; vacío donde se usa el texto del sitio. */
    public static function vipSteps(string $lang): array
    {
        $all = json_decode((string) setting('vip_steps', ''), true);
        $out = [];
        for ($i = 0; $i < 3; $i++) {
            $out[] = [trim((string) ($all[$lang][$i][0] ?? '')), trim((string) ($all[$lang][$i][1] ?? ''))];
        }
        return $out;
    }

    /** Contador de logros de Nosotros y Servicios: número, si lleva "+" y texto. Valen mientras no se guarde otra cosa en el panel → Logros. */
    public const ACHIEVEMENTS = [
        [2700, true, 'Pacientes Atendidos'],
        [6000, false, 'Casos Realizados'],
        [10, true, 'Años de Experiencia'],
        [100, true, 'Servicios'],
    ];

    public static function achievements(): array
    {
        $saved = json_decode((string) setting('achievements', ''), true);
        $out = [];
        foreach (self::ACHIEVEMENTS as $i => [$number, $plus, $label]) {
            $s = is_array($saved[$i] ?? null) ? $saved[$i] : [];
            $out[] = [
                'number' => (int) ($s['number'] ?? $number),
                'plus' => (bool) ($s['plus'] ?? $plus),
                'label' => (string) ($s['label'] ?? $label),
                'label_en' => (string) ($s['label_en'] ?? ''),
            ];
        }
        return $out;
    }

    /** Marcas con productos activos (opcionalmente de un tipo: 'servicio' | 'fisico'). */
    public static function productBrands(?string $type = null): array
    {
        $sql = "SELECT DISTINCT brand FROM products WHERE is_active = 1 AND brand IS NOT NULL AND brand <> ''";
        $params = [];
        if (in_array($type, ['servicio', 'fisico'], true)) {
            $sql .= ' AND product_type = ?';
            $params[] = $type;
        }
        return array_column(db()->fetchAll($sql . ' ORDER BY brand', $params), 'brand');
    }

    /** Precio efectivo mínimo y máximo con esos filtros (sin contar los de precio): ['min' => float, 'max' => float]. */
    public static function priceRange(array $filters = []): array
    {
        unset($filters['price_min'], $filters['price_max']);
        [$where, $params] = self::productFilters($filters);
        $price = self::listPriceSql('p');
        $row = db()->fetch("SELECT MIN($price) AS min_price, MAX($price) AS max_price FROM products p WHERE $where", $params);
        return ['min' => (float) ($row['min_price'] ?? 0), 'max' => (float) ($row['max_price'] ?? 0)];
    }

    /** ¿Producto nuevo? (creado hace menos de 30 días) */
    public static function isNew(array $product): bool
    {
        // Los servicios por sesiones no llevan la etiqueta: la lista completa entró a la vez
        return (int) ($product['sessions'] ?? 0) === 0 && !empty($product['created_at']) && strtotime((string) $product['created_at']) > time() - 30 * 86400;
    }

    /** ¿Quedan pocas unidades? (maneja inventario, hay existencias y están dentro del umbral de Ajustes) */
    public static function lowStock(array $product): bool
    {
        if (!(int) ($product['manage_stock'] ?? 0)) {
            return false;
        }
        $stock = (int) ($product['stock'] ?? 0);
        return $stock > 0 && $stock <= max(1, (int) setting('low_stock_threshold', 3));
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
