<?php
/**
 * Mapa corporal interactivo: definición de las 14 zonas y tratamientos asociados.
 * Los ids de zona son fijos: los comparte el visor JS (assets/bodymap) y la columna treatments.body_zones.
 */
final class BodyMap
{
    /**
     * Zona íntima (solo mujer). Además de los tratamientos que la tengan marcada en el panel, entran solos
     * los de la categoría "Rejuvenecimiento íntimo y postparto" y los de esta lista.
     */
    private const INTIMATE = ['zone' => 14, 'category' => 'intimo', 'slugs' => ['despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima']];

    /** Definición estática: id => vista y nombres [mujer, hombre] en español e inglés. 'only' = existe en un solo modelo; 'first' = palabra del título que va de primera. */
    public static function zones(): array
    {
        return [
            1  => ['view' => 'front', 'es' => ['Papada', 'Papada'], 'en' => ['Double chin', 'Double chin']],
            2  => ['view' => 'front', 'es' => ['Pliegues anteriores del brasier', 'Pliegues axilares anteriores'], 'en' => ['Front bra-line folds', 'Front armpit folds']],
            3  => ['view' => 'back',  'es' => ['Pliegues posteriores del brasier', 'Pliegues axilares posteriores'], 'en' => ['Back bra-line folds', 'Back armpit folds']],
            4  => ['view' => 'back',  'es' => ['Cintura posterior', 'Cintura posterior'], 'en' => ['Lower back', 'Lower back']],
            5  => ['view' => 'side',  'es' => ['Flancos', 'Flancos'], 'en' => ['Flanks', 'Flanks']],
            6  => ['view' => 'front', 'es' => ['Abdomen superior', 'Abdomen superior'], 'en' => ['Upper abdomen', 'Upper abdomen']],
            7  => ['view' => 'front', 'es' => ['Abdomen inferior', 'Abdomen inferior'], 'en' => ['Lower abdomen', 'Lower abdomen']],
            8  => ['view' => 'front', 'es' => ['Cintura anterior', 'Cintura anterior'], 'en' => ['Front waist', 'Front waist']],
            9  => ['view' => 'side',  'es' => ['Hip dips', 'Hip dips'], 'en' => ['Hip dips', 'Hip dips']],
            10 => ['view' => 'front', 'es' => ['Cara interna de los muslos', 'Cara interna de los muslos'], 'en' => ['Inner thighs', 'Inner thighs']],
            11 => ['view' => 'front', 'es' => ['Cara interna de las rodillas', 'Cara interna de las rodillas'], 'en' => ['Inner knees', 'Inner knees']],
            12 => ['view' => 'back',  'es' => ['Glúteos', 'Glúteos'], 'en' => ['Buttocks', 'Buttocks']],
            13 => ['view' => 'back',  'es' => ['Muslos posteriores', 'Muslos posteriores'], 'en' => ['Back of thighs', 'Back of thighs']],
            14 => ['view' => 'front', 'only' => 'mujer', 'first' => 'vaginal', 'es' => ['Zona íntima y vaginal', 'Zona íntima y vaginal'], 'en' => ['Intimate & vaginal area', 'Intimate & vaginal area']],
        ];
    }

    /** Opciones para el admin: [id => '1. Nombre'] en español (mujer / hombre si difieren). */
    public static function zoneOptions(): array
    {
        $options = [];
        foreach (self::zones() as $id => $z) {
            [$woman, $man] = $z['es'];
            $options[$id] = $id . '. ' . ($woman === $man ? $woman : $woman . ' / ' . lcfirst($man)) . (isset($z['only']) ? ' (solo ' . $z['only'] . ')' : '');
        }
        return $options;
    }

    /** Zonas con sus tratamientos (y productos) activos, en el idioma actual. Dos consultas, sin N+1. */
    public static function zonesForView(): array
    {
        $lang = is_en() ? 'en' : 'es';
        $byZone = [];

        $treatments = db()->fetchAll(
            "SELECT t.id, t.slug, t.title, t.title_en, t.card_title, t.card_title_en, t.excerpt, t.excerpt_en, t.intro_html, t.intro_html_en,
                    t.image, t.for_women, t.for_men, t.has_page, t.body_zones, c.slug AS category_slug
             FROM treatments t LEFT JOIN treatment_categories c ON c.id = t.category_id WHERE t.is_active = 1 ORDER BY t.sort_order, t.title"
        );
        $active = array_column($treatments, 'slug');
        $intimate = array_merge(self::INTIMATE['slugs'], array_filter(array_map(fn ($s) => Content::movedSlug($s, $active), self::INTIMATE['slugs'])));
        foreach ($treatments as $i => $t) {
            $ids = array_filter(array_map('intval', explode(',', (string) $t['body_zones'])));
            if ($t['category_slug'] === self::INTIMATE['category'] || in_array($t['slug'], $intimate, true)) {
                $ids[] = self::INTIMATE['zone'];
            }
            $treatments[$i]['zone_ids'] = array_values(array_unique($ids));
        }
        $treatments = array_values(array_filter($treatments, fn ($t) => $t['zone_ids'] !== []));

        $products = [];
        if ($treatments && setting('shop_enabled', '1') === '1') {
            $ids = array_map(fn ($t) => (int) $t['id'], $treatments);
            $in = implode(',', array_fill(0, count($ids), '?'));
            foreach (db()->fetchAll(
                "SELECT p.id, p.treatment_id, p.slug, p.name, p.name_en, p.product_type, p.price, p.compare_price, p.sale_price, p.sale_starts_at, p.sale_ends_at, p.manage_stock, p.stock, p.image, p.sale_mode, p.sessions, " . Variants::listColumns('p') . "
                 FROM products p WHERE p.is_active = 1 AND p.parent_id IS NULL AND p.treatment_id IN ($in) ORDER BY p.sort_order, p.id",
                $ids
            ) as $p) {
                $p = Content::priced($p); // precio efectivo (ofertas programadas)
                [$fromPrice, $isFrom] = Variants::from($p);
                $products[(int) $p['treatment_id']][] = [
                    'id' => (int) $p['id'],
                    'name' => tr($p, 'name'),
                    'url' => url('/producto/' . $p['slug'] . '/'),
                    'price' => $p['sale_mode'] === 'consultar' ? null : $fromPrice,
                    'from' => $isFrom,
                    // Se agrega directo (1 sesión) si se vende en línea y no hay que elegir entre varias opciones
                    'valuation' => $p['sale_mode'] === 'valoracion',
                    'direct' => $p['sale_mode'] === 'linea' && !$isFrom,
                    'sessions' => (int) $p['sessions'],
                    'compare_price' => $p['compare_price'] !== null ? (float) $p['compare_price'] : null,
                    'on_sale' => (bool) $p['on_sale'],
                    'type' => $p['product_type'] === 'servicio' ? 'servicio' : 'fisico',
                    'available' => !((int) $p['manage_stock'] && (int) $p['stock'] <= 0),
                    'image' => $p['image'] ? media($p['image']) : '',
                ];
            }
        }

        $titles = [];
        foreach ($treatments as $t) {
            $zoneIds = $t['zone_ids'];
            $titles[(int) $t['id']] = mb_strtolower($t['title'] . ' ' . $t['card_title']);
            $item = [
                'id' => (int) $t['id'],
                'slug' => $t['slug'],
                'title' => tr($t, 'card_title') ?: tr($t, 'title'),
                'excerpt' => excerpt(tr($t, 'excerpt') ?: tr($t, 'intro_html'), 160),
                'url' => (int) $t['has_page'] ? url('/' . $t['slug'] . '/') : null,
                'image' => $t['image'] ? media($t['image']) : '',
                'for_women' => (bool) $t['for_women'],
                'for_men' => (bool) $t['for_men'],
                'products' => $products[(int) $t['id']] ?? [],
                'zone_count' => count($zoneIds),
            ];
            foreach ($zoneIds as $zoneId) {
                $byZone[$zoneId][] = $item;
            }
        }

        $out = [];
        foreach (self::zones() as $id => $z) {
            // Orden por zona: primero el tratamiento que nombra la zona en su título (ej. "Tratamientos de Papada"),
            // luego los más específicos (menos zonas) y al final los generales. usort es estable: empate = sort_order.
            if (!empty($byZone[$id])) {
                $names = isset($z['first']) ? [$z['first']] : array_unique(array_map('mb_strtolower', $z['es']));
                $named = function (array $item) use ($names, $titles): int {
                    foreach ($names as $name) {
                        if (str_contains($titles[$item['id']], $name)) {
                            return 0;
                        }
                    }
                    return 1;
                };
                usort($byZone[$id], fn ($a, $b) => [$named($a), $a['zone_count']] <=> [$named($b), $b['zone_count']]);
            }

            $out[] = [
                'id' => $id,
                'name' => ['mujer' => $z[$lang][0], 'hombre' => $z[$lang][1]],
                'view' => $z['view'],
                'only' => $z['only'] ?? null,
                'treatments' => $byZone[$id] ?? [],
            ];
        }
        return $out;
    }
}
