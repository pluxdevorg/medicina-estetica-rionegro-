<?php
/**
 * Opciones y paquetes de un servicio (p. ej. "Pierna completa · 6 sesiones").
 *
 * Cada combinación es una fila de `products` con parent_id = id del servicio, así el carrito, los pedidos,
 * los cupones y Wompi la tratan como cualquier producto. El servicio (parent_id NULL) es la opción 1 por
 * 1 sesión; las filas hijas son los paquetes y las demás opciones:
 *   option_no    número de la opción (1 = la del propio servicio)
 *   option_name  a qué corresponde ese precio (zona, tamaño, cantidad…); vacío si el servicio tiene una sola
 *   sessions     sesiones que incluye (0 = el producto no se vende por sesiones)
 * sale_mode solo cuenta en el servicio: 'linea' se compra en la tienda; 'valoracion' muestra solo "Desde" el valor
 * más bajo e invita a agendar valoración; 'whatsapp' muestra los valores y se coordina por WhatsApp; 'consultar' no
 * muestra el valor.
 */
final class Variants
{
    /** Tamaños de paquete que maneja el panel (además de 1 sesión) y su descuento habitual. */
    public const PACKS = [4 => 15, 6 => 20, 10 => 25];

    public const MODES = [
        'linea' => 'Se compra en línea',
        'valoracion' => 'Muestra “Desde” el valor más bajo y se agenda valoración',
        'whatsapp' => 'Muestra el valor y se coordina por WhatsApp',
        'consultar' => 'Sin valor visible: se consulta por WhatsApp',
    ];

    /** Columnas extra para los listados: paquetes/opciones que tiene cada servicio y el menor valor por sesión. */
    public static function listColumns(string $a = 'p'): string
    {
        return "(SELECT COUNT(*) FROM products v WHERE v.parent_id = $a.id AND v.is_active = 1) AS variant_count,
                (SELECT COUNT(*) FROM products v WHERE v.parent_id = $a.id AND v.is_active = 1 AND v.sessions = 1) AS more_options,
                (SELECT MIN(v.price) FROM products v WHERE v.parent_id = $a.id AND v.is_active = 1 AND v.sessions = 1) AS variant_min";
    }

    /** Opciones activas de un servicio con sus paquetes: [['no', 'name', 'rows' => [filas con precio efectivo]], …] */
    public static function options(array $product): array
    {
        if (!empty($product['parent_id'])) {
            return [];
        }
        $rows = [$product];
        foreach (db()->fetchAll('SELECT * FROM products WHERE parent_id = ? AND is_active = 1 ORDER BY option_no, sessions', [(int) $product['id']]) as $row) {
            $rows[] = Content::priced($row);
        }
        $out = [];
        foreach ($rows as $row) {
            $no = (int) $row['option_no'];
            $out[$no] ??= ['no' => $no, 'name' => '', 'rows' => []];
            if ((int) $row['sessions'] <= 1) {
                $out[$no]['name'] = trim(tr($row, 'option_name'));
            }
            $out[$no]['rows'][] = $row;
        }
        return array_values($out);
    }

    /** ¿Hay varias opciones y alguna no dice a qué corresponde? */
    public static function unnamed(array $options): bool
    {
        return count($options) > 1 && in_array('', array_column($options, 'name'), true);
    }

    /** @return array{0: float, 1: bool} [valor a mostrar en tarjetas, si va con "Desde"] */
    public static function from(array $p): array
    {
        $price = (float) $p['price'];
        $min = isset($p['variant_min']) ? (float) $p['variant_min'] : null;
        return [$min !== null ? min($price, $min) : $price, (int) ($p['more_options'] ?? 0) > 0 || ($p['sale_mode'] ?? '') === 'valoracion'];
    }

    /** "1 sesión" / "6 sesiones" */
    public static function sessionsLabel(int $n, ?string $lang = null): string
    {
        $en = ($lang ?? (is_en() ? 'en' : 'es')) === 'en';
        return $n === 1 ? ($en ? '1 session' : '1 sesión') : $n . ($en ? ' sessions' : ' sesiones');
    }

    /** Nombre completo de una combinación para el carrito y el pedido. */
    private static function fullName(string $base, string $option, int $sessions, string $lang): string
    {
        $suffix = ($option !== '' ? ' · ' . $option : '') . ($sessions > 0 ? ' · ' . self::sessionsLabel($sessions, $lang) : '');
        return mb_substr($base, 0, 190 - mb_strlen($suffix)) . $suffix;
    }

    /** El servicio mismo vale por 1 sesión de la opción 1: en el carrito y el pedido debe quedar escrito. */
    public static function forCart(array $row): array
    {
        if (empty($row['parent_id']) && (int) ($row['sessions'] ?? 0) > 0) {
            $en = trim((string) $row['name_en']);
            $row['name'] = self::fullName((string) $row['name'], trim((string) $row['option_name']), (int) $row['sessions'], 'es');
            if ($en !== '') {
                $row['name_en'] = self::fullName($en, trim((string) ($row['option_name_en'] ?: $row['option_name'])), (int) $row['sessions'], 'en');
            }
        }
        return $row;
    }

    // ------------------------------------------------------------- Panel

    /** Filas del editor: datos guardados o, si hubo un error, lo que la persona escribió. */
    public static function editorRows(?array $row): array
    {
        if (isset($_SESSION['_old']['variants']) && is_array($_SESSION['_old']['variants'])) {
            $out = [];
            foreach ($_SESSION['_old']['variants'] as $no => $v) {
                $out[(string) $no] = is_array($v) ? $v : [];
            }
            return $out;
        }
        $out = ['1' => ['name' => (string) ($row['option_name'] ?? ''), 'name_en' => (string) ($row['option_name_en'] ?? '')]];
        if ($row) {
            foreach (db()->fetchAll('SELECT * FROM products WHERE parent_id = ? AND is_active = 1 ORDER BY option_no, sessions', [(int) $row['id']]) as $v) {
                $no = (string) (int) $v['option_no'];
                $out[$no] ??= ['name' => '', 'name_en' => ''];
                if ($no !== '1' && (int) $v['sessions'] === 1) {
                    $out[$no]['name'] = (string) $v['option_name'];
                    $out[$no]['name_en'] = (string) $v['option_name_en'];
                }
                $out[$no][(int) $v['sessions']] = number_format((float) $v['price'], 0, ',', '.');
            }
        }
        return $out;
    }

    /** Lee la tabla del formulario. @return array{0: array, 1: ?string} [opciones, mensaje de error] */
    private static function parse(mixed $posted): array
    {
        $out = [];
        foreach (is_array($posted) ? $posted : [] as $key => $v) {
            if (!is_array($v)) {
                continue;
            }
            $text = fn (string $k) => trim(preg_replace('/\s+/u', ' ', strip_tags(is_string($v[$k] ?? null) ? $v[$k] : '')));
            $first = (string) $key === '1';
            $opt = ['no' => ctype_digit((string) $key) ? (int) $key : 0, 'name' => $text('name'), 'name_en' => $text('name_en'), 'prices' => []];
            $label = $opt['name'] !== '' ? '“' . $opt['name'] . '”' : 'la opción ' . (count($out) + 1);
            if (mb_strlen($opt['name']) > 120 || mb_strlen($opt['name_en']) > 120) {
                return [[], 'El nombre de ' . $label . ' es muy largo (máximo 120 caracteres).'];
            }
            foreach ($first ? array_keys(self::PACKS) : [1, ...array_keys(self::PACKS)] as $n) {
                $raw = trim(is_string($v[$n] ?? null) ? $v[$n] : '');
                if ($raw === '') {
                    continue;
                }
                $price = AdminCrud::parseMoney($raw);
                if ($price === null || $price <= 0 || $price > 9999999999) {
                    return [[], 'Revisa el valor de ' . self::sessionsLabel($n, 'es') . ' en ' . $label . ': escríbelo en pesos, por ejemplo 120000 o 120.000.'];
                }
                $opt['prices'][$n] = $price;
            }
            if (!$first) {
                if ($opt['name'] === '' && !$opt['prices']) {
                    continue; // fila vacía: no se guarda
                }
                if (!isset($opt['prices'][1])) {
                    return [[], 'Falta el valor de 1 sesión en ' . $label . '.'];
                }
            }
            $out[] = $opt;
        }
        return [$out, null];
    }

    /** Errores del formulario del servicio: ['variants' => …, 'sale_mode' => …] */
    public static function validate(array $data): array
    {
        if (!isset($_POST['variants'])) {
            return [];
        }
        [$options, $error] = self::parse($_POST['variants']);
        if ($error !== null) {
            return ['variants' => $error];
        }
        $names = array_map(fn ($o) => mb_strtolower($o['name']), $options);
        if (count($options) > 1 && ($data['sale_mode'] ?? 'linea') === 'linea' && in_array('', $names, true)) {
            return ['variants' => 'Para vender en línea, escribe a qué corresponde cada valor (zona, tamaño, cantidad…). Si no quieres nombrarlos, elige “Desde el valor más bajo y se agenda valoración”.'];
        }
        $filled = array_filter($names, 'strlen');
        if (count($filled) !== count(array_unique($filled))) {
            return ['variants' => 'Hay dos opciones con el mismo nombre: el cliente no podría distinguirlas.'];
        }
        return [];
    }

    /** Guarda la tabla de opciones y paquetes de un servicio (después de guardar el servicio). */
    public static function save(int $parentId): void
    {
        if (!isset($_POST['variants'])) {
            self::sync($parentId);
            return;
        }
        [$options, $error] = self::parse($_POST['variants']);
        if ($error !== null) {
            return; // ya lo impidió validate()
        }
        db()->transaction(function () use ($parentId, $options) {
            $existing = [];
            $maxNo = 1;
            foreach (db()->fetchAll('SELECT id, option_no, sessions FROM products WHERE parent_id = ? FOR UPDATE', [$parentId]) as $r) {
                $existing[$r['option_no'] . '-' . $r['sessions']] = (int) $r['id'];
                $maxNo = max($maxNo, (int) $r['option_no']);
            }
            $keep = [];
            foreach ($options as $opt) {
                $no = $opt['no'] > 0 && $opt['no'] <= $maxNo ? $opt['no'] : ++$maxNo;
                if ($no === 1) {
                    db()->update('products', ['option_name' => $opt['name'] ?: null, 'option_name_en' => $opt['name_en'] ?: null], 'id = :id', ['id' => $parentId]);
                }
                foreach ($opt['prices'] as $sessions => $price) {
                    $data = ['option_name' => $opt['name'] ?: null, 'option_name_en' => $opt['name_en'] ?: null, 'price' => $price, 'is_active' => 1, 'updated_at' => now()];
                    $id = $existing[$no . '-' . $sessions] ?? null;
                    if ($id) {
                        db()->update('products', $data, 'id = :id', ['id' => $id]);
                    } else {
                        $id = db()->insert('products', $data + [
                            'parent_id' => $parentId, 'option_no' => $no, 'sessions' => $sessions, 'product_type' => 'servicio',
                            'name' => '-', 'slug' => 'v-' . $parentId . '-' . $no . '-' . $sessions, 'manage_stock' => 0, 'created_at' => now(),
                        ]);
                    }
                    $keep[] = $id;
                }
            }
            foreach (array_diff($existing, $keep) as $id) {
                // Con pedidos se conserva oculta (historial y reseñas); sin pedidos se borra
                if ((int) db()->fetchColumn('SELECT COUNT(*) FROM order_items WHERE product_id = ?', [$id])) {
                    db()->update('products', ['is_active' => 0, 'updated_at' => now()], 'id = :id', ['id' => $id]);
                } else {
                    db()->delete('products', 'id = :id', ['id' => $id]);
                }
            }
            self::sync($parentId);
        });
    }

    /** Copia a las filas hijas lo que heredan del servicio (nombre, foto, categoría…) y recalcula el valor por separado. */
    public static function sync(int $parentId): void
    {
        $p = db()->fetch('SELECT * FROM products WHERE id = ?', [$parentId]);
        if (!$p) {
            return;
        }
        $children = db()->fetchAll('SELECT * FROM products WHERE parent_id = ? ORDER BY option_no, sessions', [$parentId]);
        if (!$children) {
            return;
        }
        if ((int) $p['sessions'] === 0) {
            db()->update('products', ['sessions' => 1], 'id = :id', ['id' => $parentId]);
        }
        $unit = [1 => (float) $p['price']];
        foreach ($children as $c) {
            if ((int) $c['sessions'] === 1) {
                $unit[(int) $c['option_no']] = (float) $c['price'];
            }
        }
        foreach ($children as $c) {
            $n = (int) $c['sessions'];
            $separate = ($unit[(int) $c['option_no']] ?? 0) * $n;
            db()->update('products', [
                'name' => self::fullName((string) $p['name'], trim((string) $c['option_name']), $n, 'es'),
                'name_en' => trim((string) $p['name_en']) !== '' ? self::fullName((string) $p['name_en'], trim((string) ($c['option_name_en'] ?: $c['option_name'])), $n, 'en') : null,
                'category_id' => $p['category_id'], 'treatment_id' => $p['treatment_id'], 'image' => $p['image'], 'sort_order' => $p['sort_order'],
                'compare_price' => $n > 1 && $separate > (float) $c['price'] ? $separate : null,
            ], 'id = :id', ['id' => (int) $c['id']]);
        }
    }

    /** Al duplicar un servicio se copian también sus opciones y paquetes. */
    public static function copy(int $fromId, int $toId): void
    {
        foreach (db()->fetchAll('SELECT * FROM products WHERE parent_id = ? AND is_active = 1', [$fromId]) as $row) {
            unset($row['id']);
            db()->insert('products', [
                'parent_id' => $toId, 'slug' => 'v-' . $toId . '-' . $row['option_no'] . '-' . $row['sessions'], 'sku' => null,
                'sale_price' => null, 'sale_starts_at' => null, 'sale_ends_at' => null, 'rating_avg' => 0, 'rating_count' => 0,
                'created_at' => now(), 'updated_at' => now(),
            ] + $row);
        }
        self::sync($toId);
    }

    /** Mensaje de WhatsApp para pedir la valoración de un servicio. */
    public static function valuationLink(string $name): string
    {
        return whatsapp_link(__('¡Hola! Quiero agendar una valoración para {producto}.', ['producto' => $name]));
    }

    /** Servicios que esperan que alguien escriba a qué corresponde cada precio (aviso del panel). */
    public static function pendingNames(): int
    {
        return (int) db()->fetchColumn('SELECT COUNT(*) FROM products p WHERE ' . self::pendingSql('p'));
    }

    /** Condición SQL: servicio con varias opciones y al menos una sin nombre. */
    public static function pendingSql(string $a = 'products'): string
    {
        return "$a.parent_id IS NULL AND $a.sale_mode <> 'valoracion' AND EXISTS (SELECT 1 FROM products v WHERE v.parent_id = $a.id AND v.is_active = 1 AND v.sessions = 1
            AND (COALESCE(v.option_name, '') = '' OR COALESCE($a.option_name, '') = ''))";
    }
}
