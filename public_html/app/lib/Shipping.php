<?php
/**
 * Envíos por zonas de Colombia.
 *
 * - Los formularios envían y los pedidos guardan NOMBRES (departamento, ciudad); aquí se
 *   resuelven a códigos DANE sin distinguir tildes, mayúsculas, espacios ni puntuación
 *   ("Bogotá D.C." = "Bogota, D.C." = "bogota dc"). Datos: app/data/colombia.php.
 * - Zona de un destino: municipio exacto → departamento completo → zona por defecto
 *   → (si no hay zonas activas) el ajuste antiguo 'shipping_cost'.
 * - Costo = costo base + 'extra_per_kg' por cada kg o fracción adicional al primero.
 */
final class Shipping
{
    /**
     * Transportadoras usuales en Colombia. 'url' lleva {guia} cuando se verificó que la página de
     * rastreo acepta el número de guía en la dirección; si no, es la página general de rastreo
     * (el cliente copia la guía allí).
     */
    public const CARRIERS = [
        'servientrega'    => ['name' => 'Servientrega', 'url' => 'https://www.servientrega.com/wps/portal/rastreo-envio'],
        'coordinadora'    => ['name' => 'Coordinadora', 'url' => 'https://coordinadora.com/rastreo/rastreo-de-guia/detalle-de-rastreo-de-guia/?guia={guia}'],
        'interrapidisimo' => ['name' => 'Interrapidísimo', 'url' => 'https://www.interrapidisimo.com/'],
        'envia'           => ['name' => 'Envía', 'url' => 'https://envia.co/'],
        'tcc'             => ['name' => 'TCC', 'url' => 'https://www.tcc.com.co/'],
        'deprisa'         => ['name' => 'Deprisa', 'url' => 'https://www.deprisa.com/'],
        '472'             => ['name' => '4-72', 'url' => 'https://svc1.sipost.co/trazawebsip2/default.aspx?Buscar={guia}'],
    ];

    /** Nombres alternativos de departamentos (clave normalizada → código DANE). */
    private const DEPT_ALIASES = [
        'bogota' => '11', 'bogotadc' => '11', 'distritocapital' => '11', 'bogotadistritocapital' => '11', 'santafedebogota' => '11',
        'valle' => '76', 'guajira' => '44', 'nortesantander' => '54', 'sanandres' => '88', 'sanandresislas' => '88',
        'archipielagodesanandresprovidenciaysantacatalina' => '88', 'sanandresprovidenciaysantacatalina' => '88',
    ];

    private static ?array $data = null;
    private static array $zoneCache = [];

    // ------------------------------------------------------------------ Datos de Colombia

    /** ['05' => ['name' => 'Antioquia', 'cities' => ['05001' => 'Medellín', ...]], ...] con códigos como texto. */
    private static function data(): array
    {
        if (self::$data === null) {
            $raw = require APP_PATH . '/data/colombia.php';
            self::$data = [];
            foreach ($raw as $code => $dept) {
                $cities = [];
                foreach ($dept['cities'] as $cc => $name) {
                    $cities[str_pad((string) $cc, 5, '0', STR_PAD_LEFT)] = $name;
                }
                self::$data[str_pad((string) $code, 2, '0', STR_PAD_LEFT)] = ['name' => $dept['name'], 'cities' => $cities];
            }
        }
        return self::$data;
    }

    /** Departamentos [código => nombre], en orden alfabético. */
    public static function departments(): array
    {
        $out = array_map(fn ($d) => $d['name'], self::data());
        uasort($out, fn ($a, $b) => strcmp(self::key($a), self::key($b)));
        return $out;
    }

    /** Municipios [código => nombre] de un departamento (por código o nombre), en orden alfabético. */
    public static function cities(string $deptCodeOrName): array
    {
        $code = self::resolveDepartment($deptCodeOrName);
        if ($code === null) {
            return [];
        }
        $out = self::data()[$code]['cities'];
        uasort($out, fn ($a, $b) => strcmp(self::key($a), self::key($b)));
        return $out;
    }

    public static function departmentName(?string $code): ?string
    {
        return $code !== null ? (self::data()[$code]['name'] ?? null) : null;
    }

    public static function cityName(?string $code): ?string
    {
        if ($code === null || strlen($code) !== 5) {
            return null;
        }
        return self::data()[substr($code, 0, 2)]['cities'][$code] ?? null;
    }

    /** Texto en palabras sin tildes ni puntuación: "Bogotá, D.C." → "bogota dc". */
    public static function normalize(?string $text): string
    {
        $t = mb_strtolower(trim((string) $text), 'UTF-8');
        $t = strtr($t, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u', 'â' => 'a', 'ê' => 'e', 'î' => 'i', 'ô' => 'o', 'û' => 'u']);
        $t = str_replace(['.', "'", '´', '’'], '', $t);
        $t = preg_replace('/[^a-z0-9]+/', ' ', $t);
        return trim(preg_replace('/\s+/', ' ', $t));
    }

    /** Clave de comparación: normalize() sin espacios. */
    private static function key(?string $text): string
    {
        return str_replace(' ', '', self::normalize($text));
    }

    /** Sin artículo inicial: "el retiro" → "retiro". */
    private static function keyNoArticle(string $normalized): string
    {
        return str_replace(' ', '', preg_replace('/^(el|la|los|las)\s+/', '', $normalized));
    }

    private static function resolveDepartment(?string $dept): ?string
    {
        $dept = trim((string) $dept);
        if ($dept === '') {
            return null;
        }
        if (preg_match('/^\d{1,2}$/', $dept)) {
            $code = str_pad($dept, 2, '0', STR_PAD_LEFT);
            return isset(self::data()[$code]) ? $code : null;
        }
        $k = self::key($dept);
        foreach (self::data() as $code => $d) {
            if (self::key($d['name']) === $k) {
                return $code;
            }
        }
        return self::DEPT_ALIASES[$k] ?? null;
    }

    /** Busca un municipio dentro de un departamento (exacto, sin artículo o forma corta única: "Cali" → "Santiago de Cali"). */
    private static function findCityIn(string $deptCode, string $city): ?string
    {
        $cities = self::data()[$deptCode]['cities'] ?? [];
        $n = self::normalize($city);
        if ($n === '') {
            return null;
        }
        $k = str_replace(' ', '', $n);
        foreach ($cities as $code => $name) {
            if (self::key($name) === $k) {
                return $code;
            }
        }
        $ka = self::keyNoArticle($n);
        foreach ($cities as $code => $name) {
            if (self::keyNoArticle(self::normalize($name)) === $ka) {
                return $code;
            }
        }
        if (mb_strlen($n) >= 4) {
            $hits = [];
            foreach ($cities as $code => $name) {
                $nn = self::normalize($name);
                if (str_ends_with($nn, ' ' . $n) || str_starts_with($nn, $n . ' ')) {
                    $hits[] = $code;
                }
            }
            if (count($hits) === 1) {
                return $hits[0];
            }
        }
        return null;
    }

    /**
     * Nombre (o código) de departamento y ciudad → [códigoDepto|null, códigoMunicipio|null].
     * Si el municipio no pertenece al departamento devuelve [depto, null].
     * Sin departamento, busca el municipio en todo el país (solo si el nombre es único).
     */
    public static function resolve(?string $dept, ?string $city): array
    {
        $city = trim((string) $city);
        $deptCode = self::resolveDepartment($dept);
        if ($city !== '' && preg_match('/^\d{5}$/', $city) && self::cityName($city) !== null) {
            $cityCode = $city;
            return ($deptCode === null || $deptCode === substr($cityCode, 0, 2)) ? [substr($cityCode, 0, 2), $cityCode] : [$deptCode, null];
        }
        // Bogotá es su propio "departamento": se acepta aunque elijan Cundinamarca
        if (in_array(self::key($city), ['bogota', 'bogotadc', 'santafedebogota', 'bogotadistritocapital'], true)) {
            return ['11', '11001'];
        }
        if ($deptCode !== null) {
            if ($deptCode === '11' && $city === '') {
                return ['11', '11001'];
            }
            return [$deptCode, $city !== '' ? self::findCityIn($deptCode, $city) : null];
        }
        if ($city === '') {
            return [null, null];
        }
        $hits = [];
        foreach (array_keys(self::data()) as $code) {
            $found = self::findCityIn($code, $city);
            if ($found !== null) {
                $hits[] = $found;
            }
        }
        return count($hits) === 1 ? [substr($hits[0], 0, 2), $hits[0]] : [null, null];
    }

    // ------------------------------------------------------------------ Zonas

    public static function hasActiveZones(): bool
    {
        if (!array_key_exists('has', self::$zoneCache)) {
            self::$zoneCache['has'] = (int) db()->fetchColumn('SELECT COUNT(*) FROM shipping_zones WHERE is_active = 1') > 0;
        }
        return self::$zoneCache['has'];
    }

    /**
     * Zona que atiende un destino (nombres o códigos). Municipio exacto → departamento completo
     * → zona por defecto. null si no hay zonas activas o ninguna aplica.
     */
    public static function zoneFor(?string $dept, ?string $city): ?array
    {
        [$deptCode, $cityCode] = self::resolve($dept, $city);
        $cacheKey = 'z:' . $deptCode . ':' . $cityCode;
        if (array_key_exists($cacheKey, self::$zoneCache)) {
            return self::$zoneCache[$cacheKey];
        }
        $zone = null;
        if ($cityCode !== null) {
            $zone = db()->fetch(
                'SELECT z.* FROM shipping_zone_places pl JOIN shipping_zones z ON z.id = pl.zone_id
                 WHERE z.is_active = 1 AND pl.municipality_code = ? ORDER BY z.sort_order, z.id LIMIT 1',
                [$cityCode]
            );
        }
        if (!$zone && $deptCode !== null) {
            $zone = db()->fetch(
                'SELECT z.* FROM shipping_zone_places pl JOIN shipping_zones z ON z.id = pl.zone_id
                 WHERE z.is_active = 1 AND pl.department_code = ? AND pl.municipality_code IS NULL ORDER BY z.sort_order, z.id LIMIT 1',
                [$deptCode]
            );
        }
        if (!$zone) {
            $zone = db()->fetch('SELECT * FROM shipping_zones WHERE is_active = 1 AND is_default = 1 ORDER BY sort_order, id LIMIT 1');
        }
        return self::$zoneCache[$cacheKey] = $zone ?: null;
    }

    /** Zonas activas con sus lugares en texto, para la página pública "Envíos y entregas". */
    public static function zonesForDisplay(): array
    {
        $zones = db()->fetchAll('SELECT * FROM shipping_zones WHERE is_active = 1 ORDER BY sort_order, id');
        if (!$zones) {
            return [];
        }
        $places = db()->fetchAll('SELECT zone_id, department_code, municipality_code FROM shipping_zone_places ORDER BY id');
        $byZone = [];
        foreach ($places as $pl) {
            $byZone[(int) $pl['zone_id']][] = $pl['municipality_code'] !== null
                ? (self::cityName($pl['municipality_code']) ?? $pl['municipality_code'])
                : __('todo {departamento}', ['departamento' => self::departmentName($pl['department_code']) ?? $pl['department_code']]);
        }
        $global = (float) setting('free_shipping_threshold', 0);
        foreach ($zones as &$z) {
            $z['places_list'] = $byZone[(int) $z['id']] ?? [];
            $z['eta'] = self::etaText((int) $z['eta_min_days'], (int) $z['eta_max_days']);
            $threshold = self::freeThreshold($z, $global);
            $z['free_threshold'] = $threshold > 0 ? $threshold : null;
        }
        unset($z);
        return $zones;
    }

    private static function freeThreshold(array $zone, float $global): float
    {
        return match ($zone['free_mode'] ?? 'global') {
            'never'  => 0.0,
            'custom' => (float) ($zone['free_from'] ?? 0),
            default  => $global,
        };
    }

    public static function etaText(int $min, int $max): string
    {
        $min = max(0, $min);
        $max = max($min, $max);
        if ($max <= 1) {
            return __('1 día hábil');
        }
        if ($min === $max) {
            return __('{n} días hábiles', ['n' => $max]);
        }
        return __('{min} a {max} días hábiles', ['min' => $min, 'max' => $max]);
    }

    /**
     * Cotiza el envío a un destino.
     * $subtotal: subtotal del carrito ya con el descuento del cupón (decide el envío gratis).
     * @return array{known: bool, zone: ?array, cost: float, free: bool, free_from: ?float, missing_for_free: float,
     *               eta: string, carrier: ?string, cod: bool, department_code: ?string, city_code: ?string,
     *               unavailable: bool, never_free: bool}
     */
    public static function quote(?string $dept, ?string $city, float $subtotal, int $weightGrams = 0): array
    {
        [$deptCode, $cityCode] = self::resolve($dept, $city);
        $global = (float) setting('free_shipping_threshold', 0);
        $base = [
            'known' => false, 'zone' => null, 'cost' => 0.0, 'free' => false, 'free_from' => null,
            'missing_for_free' => 0.0, 'eta' => '', 'carrier' => null, 'cod' => true,
            'department_code' => $deptCode, 'city_code' => $cityCode,
            // unavailable: hay zonas activas pero ninguna atiende ese municipio (no se despacha allí).
            // never_free: la zona está marcada "nunca gratis" (tampoco aplica un cupón de envío gratis).
            'unavailable' => false, 'never_free' => false,
        ];
        $zone = self::hasActiveZones() ? self::zoneFor($deptCode, $cityCode) : null;

        if ($zone === null) {
            if (self::hasActiveZones()) {
                // Con zonas activas, un municipio que no cae en ninguna (ni hay zona por defecto) NO se
                // cotiza con la tarifa de respaldo: no se puede comprar con envío a ese destino.
                return ['unavailable' => $cityCode !== null] + $base;
            }
            // Sin ninguna zona activa: tarifa fija de respaldo de Ajustes
            $cost = (float) setting('shipping_cost', 0);
            $free = $global > 0 && $subtotal >= $global;
            return [
                'known' => true, 'cost' => $free ? 0.0 : $cost, 'free' => $free || $cost <= 0,
                'free_from' => $global > 0 ? $global : null,
                'missing_for_free' => ($global > 0 && !$free) ? max(0, $global - $subtotal) : 0.0,
                'eta' => self::etaText(2, 6),
            ] + $base;
        }
        if ($cityCode === null) {
            return $base; // falta el municipio: aún no se puede cotizar
        }

        $extraKg = max(0, (int) ceil(max(0, $weightGrams) / 1000) - 1);
        $cost = (float) $zone['base_cost'] + $extraKg * (float) $zone['extra_per_kg'];
        $threshold = self::freeThreshold($zone, $global);
        $free = $threshold > 0 && $subtotal >= $threshold;
        return [
            'known' => true,
            'zone' => [
                'id' => (int) $zone['id'], 'name' => $zone['name'], 'description' => $zone['description'],
                'eta_min_days' => (int) $zone['eta_min_days'], 'eta_max_days' => (int) $zone['eta_max_days'],
            ],
            'cost' => $free ? 0.0 : max(0.0, $cost),
            'free' => $free || $cost <= 0,
            'free_from' => $threshold > 0 ? $threshold : null,
            'missing_for_free' => ($threshold > 0 && !$free) ? max(0, $threshold - $subtotal) : 0.0,
            'eta' => self::etaText((int) $zone['eta_min_days'], (int) $zone['eta_max_days']),
            'carrier' => $zone['carrier'] ?: null,
            'cod' => (bool) (int) $zone['cod_available'],
            'never_free' => ($zone['free_mode'] ?? 'global') === 'never',
        ] + $base;
    }

    // ------------------------------------------------------------------ Destino en la sesión

    /**
     * Destino elegido por el visitante (sesión 'ship_to'); si no eligió, la ciudad de su perfil.
     * @return ?array{department: string, city: string, department_code: ?string, city_code: ?string}
     */
    public static function destination(): ?array
    {
        $d = $_SESSION['ship_to'] ?? null;
        if (!is_array($d)) {
            $user = auth_user();
            if (!$user || (trim((string) $user['department']) === '' && trim((string) $user['city']) === '')) {
                return null;
            }
            $d = ['department' => (string) $user['department'], 'city' => (string) $user['city']];
        }
        [$dc, $cc] = self::resolve($d['department'] ?? '', $d['city'] ?? '');
        return [
            'department' => self::departmentName($dc) ?? (string) ($d['department'] ?? ''),
            'city' => self::cityName($cc) ?? (string) ($d['city'] ?? ''),
            'department_code' => $dc,
            'city_code' => $cc,
        ];
    }

    /** Guarda el destino en la sesión (con los nombres oficiales si se reconocen) y lo devuelve. */
    public static function setDestination(?string $dept, ?string $city): array
    {
        $dept = mb_substr(trim((string) $dept), 0, 100);
        $city = mb_substr(trim((string) $city), 0, 100);
        [$dc, $cc] = self::resolve($dept, $city);
        $_SESSION['ship_to'] = [
            'department' => self::departmentName($dc) ?? $dept,
            'city' => self::cityName($cc) ?? $city,
        ];
        return self::destination();
    }

    // ------------------------------------------------------------------ Transportadoras

    /** Clave de CARRIERS a partir de la clave o del nombre ("Interrapidisimo", "4-72"…), o null. */
    public static function carrierKey(?string $carrier): ?string
    {
        $k = self::key($carrier);
        if ($k === '') {
            return null;
        }
        foreach (self::CARRIERS as $key => $c) {
            if ($k === self::key($key) || $k === self::key($c['name'])) {
                return $key;
            }
        }
        return null;
    }

    /** Nombre para mostrar de una transportadora (el texto tal cual si no es una conocida). */
    public static function carrierName(?string $carrier): string
    {
        $key = self::carrierKey($carrier);
        return $key ? self::CARRIERS[$key]['name'] : trim((string) $carrier);
    }

    /** Enlace de rastreo de una guía (página general si la transportadora no admite la guía en la URL). */
    public static function trackingUrl(?string $carrier, ?string $trackingNumber): ?string
    {
        $key = self::carrierKey($carrier);
        if ($key === null) {
            return null;
        }
        $url = self::CARRIERS[$key]['url'];
        $guide = trim((string) $trackingNumber);
        if (str_contains($url, '{guia}')) {
            return $guide !== '' ? str_replace('{guia}', rawurlencode($guide), $url) : null;
        }
        return $url;
    }
}
