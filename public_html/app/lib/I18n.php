<?php
/**
 * Soporte bilingüe español / inglés.
 *
 * - El español es el idioma principal (URLs sin prefijo).
 * - El inglés usa el prefijo /en/ con las mismas rutas: /en/toxina-botulinica-botox/
 *   (igual que el sitio anterior con TranslatePress, para conservar el SEO).
 * - Los textos fijos de las plantillas se escriben en español dentro de __('...')
 *   y su traducción está en app/lang/en.php.
 * - El contenido de la base de datos usa columnas *_en (title_en, body_html_en…);
 *   si están vacías se muestra el texto en español.
 */
final class I18n
{
    public const DEFAULT = 'es';
    public const LOCALES = ['es' => 'Español', 'en' => 'English'];

    private static string $locale = self::DEFAULT;
    private static array $dictionaries = [];

    public static function set(string $locale): void
    {
        self::$locale = isset(self::LOCALES[$locale]) ? $locale : self::DEFAULT;
    }

    public static function get(): string
    {
        return self::$locale;
    }

    /** Ejecuta $fn temporalmente en otro idioma (p. ej. correos al cliente o al administrador). */
    public static function with(string $locale, callable $fn): mixed
    {
        $previous = self::$locale;
        self::set($locale);
        try {
            return $fn();
        } finally {
            self::$locale = $previous;
        }
    }

    public static function translate(string $text): string
    {
        if (self::$locale === self::DEFAULT) {
            return $text;
        }
        if (!isset(self::$dictionaries[self::$locale])) {
            $file = APP_PATH . '/lang/' . self::$locale . '.php';
            self::$dictionaries[self::$locale] = is_file($file) ? require $file : [];
        }
        return self::$dictionaries[self::$locale][$text] ?? $text;
    }

    /** Detecta el idioma por el prefijo de la URL y devuelve la ruta sin el prefijo. */
    public static function detect(string $path): string
    {
        if (preg_match('#^/en(/|$)#', $path)) {
            self::set('en');
            $path = substr($path, 3);
            return $path === '' ? '/' : $path;
        }
        self::set(self::DEFAULT);
        return $path;
    }

    /** Rutas que nunca llevan prefijo de idioma. */
    public static function isNeutralPath(string $path): bool
    {
        return (bool) preg_match('#^/(assets|uploads|admin|favicon\.ico|robots\.txt|sitemap\.xml|pago/wompi/eventos|mi-cuenta/ingresar/google/callback)(/|$)#', $path);
    }

    /** Agrega el prefijo de idioma a una ruta interna ("/tienda/" → "/en/tienda/"). */
    public static function localize(string $path, ?string $locale = null): string
    {
        $locale ??= self::$locale;
        $path = '/' . ltrim($path, '/');
        if ($locale === self::DEFAULT || self::isNeutralPath($path) || preg_match('#^/en(/|$)#', $path)) {
            return $path;
        }
        return '/' . $locale . ($path === '/' ? '/' : $path);
    }
}

/** Traduce un texto fijo. Admite reemplazos: __('Hola, {nombre}', ['nombre' => 'Ana']). */
function __(string $text, array $replace = []): string
{
    $out = I18n::translate($text);
    foreach ($replace as $key => $value) {
        $out = str_replace('{' . $key . '}', (string) $value, $out);
    }
    return $out;
}

function is_en(): bool
{
    return I18n::get() === 'en';
}

/** Campo traducido de un registro de la BD: tr($tratamiento, 'title') usa title_en en inglés. */
function tr(?array $row, string $field): string
{
    if (!$row) {
        return '';
    }
    if (I18n::get() !== I18n::DEFAULT) {
        $value = $row[$field . '_' . I18n::get()] ?? null;
        if ($value !== null && trim((string) $value) !== '') {
            return (string) $value;
        }
    }
    return (string) ($row[$field] ?? '');
}

/** Ajuste con versión en inglés opcional (offer_title → offer_title_en). */
function setting_l(string $key): string
{
    if (is_en()) {
        $value = (string) setting($key . '_en', '');
        if ($value !== '') {
            return $value;
        }
    }
    return (string) setting($key);
}

/** URL de la página actual en otro idioma (para el selector de idioma y hreflang). */
function url_in_locale(string $locale, ?string $path = null): string
{
    $path ??= request_path();
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    return base_path() . I18n::localize($path, $locale) . ($qs !== '' && $_SERVER['REQUEST_METHOD'] === 'GET' ? '?' . $qs : '');
}
