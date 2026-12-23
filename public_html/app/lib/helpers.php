<?php
/**
 * Funciones de uso general disponibles en todo el sitio.
 */

/** La base de datos no responde (se atiende con una página de mantenimiento, código 503). */
class DatabaseDownException extends RuntimeException
{
}

/** Error con un mensaje pensado para mostrarse al visitante (nunca errores técnicos de BD). */
class UserFacingException extends RuntimeException
{
}

// ---------------------------------------------------------------
// Configuración, base de datos y ajustes
// ---------------------------------------------------------------

function config(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['__config'] ?? [];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function db(): Database
{
    static $db = null;
    static $failure = null;
    if ($failure !== null) {
        throw $failure; // Ya se intentó en esta página: no se hace esperar otra vez al visitante
    }
    if ($db === null) {
        try {
            $db = new Database(config('db'));
        } catch (PDOException $e) {
            throw $failure = new DatabaseDownException('Sin conexión con la base de datos: ' . $e->getMessage(), 0, $e);
        }
    }
    return $db;
}

/** Lee un ajuste de la tabla settings (con caché por petición). */
function setting(string $key, mixed $default = ''): mixed
{
    static $cache = null;
    if ($cache === null || $key === '__reset') {
        $cache = [];
        foreach (db()->fetchAll('SELECT setting_key, setting_value FROM settings') as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
        if ($key === '__reset') {
            return null;
        }
    }
    $value = $cache[$key] ?? null;
    if ($value === null) {
        // Solo si el ajuste nunca se guardó: valor por defecto de app/admin/settings.php.
        // Un valor guardado vacío ('') se respeta (así "déjalo vacío para no mostrarlo" funciona).
        return setting_defaults()[$key] ?? $default;
    }
    return $value;
}

/** Valores por defecto declarados en app/admin/settings.php. */
function setting_defaults(): array
{
    static $defaults = null;
    if ($defaults === null) {
        $defaults = [];
        foreach (require APP_PATH . '/admin/settings.php' as $group) {
            foreach ($group['fields'] as $key => $field) {
                if (isset($field['default'])) {
                    $defaults[$key] = $field['default'];
                }
            }
        }
    }
    return $defaults;
}

function save_setting(string $key, ?string $value): void
{
    $exists = db()->fetchColumn('SELECT COUNT(*) FROM settings WHERE setting_key = ?', [$key]);
    if ($exists) {
        db()->update('settings', ['setting_value' => $value], 'setting_key = :k', ['k' => $key]);
    } else {
        db()->insert('settings', ['setting_key' => $key, 'setting_value' => $value]);
    }
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

// ---------------------------------------------------------------
// URLs y recursos
// ---------------------------------------------------------------

/** Ruta base del sitio (vacía si está en la raíz del dominio). */
function base_path(): string
{
    static $base = null;
    if ($base === null) {
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    }
    return $base;
}

/** URL interna; en la versión en inglés agrega automáticamente el prefijo /en/. */
function url(string $path = '/'): string
{
    if (preg_match('#^(https?:|mailto:|tel:|\#)#', $path)) {
        return $path;
    }
    return base_path() . I18n::localize($path);
}

/** URL absoluta (para correos, sitemap, Open Graph y pasarela de pago). */
function absolute_url(string $path = '/', ?string $locale = null): string
{
    if (preg_match('#^https?://#', $path)) {
        return $path;
    }
    $root = rtrim((string) config('app_url', ''), '/');
    if ($root === '') {
        $scheme = is_https() ? 'https' : 'http';
        $root = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . base_path();
    }
    // Rutas que ya vienen con base_path (p. ej. de asset()) no se vuelven a localizar
    $base = base_path();
    if ($base !== '' && str_starts_with($path, $base . '/')) {
        $path = substr($path, strlen($base));
    }
    return $root . I18n::localize($path, $locale);
}

function asset(string $path): string
{
    $file = PUBLIC_PATH . '/assets/' . ltrim($path, '/');
    $version = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('assets/' . ltrim($path, '/')) . $version;
}

/** URL de una imagen guardada en /uploads (o URL externa tal cual). */
function media(?string $path, string $fallback = ''): string
{
    if (!$path) {
        return $fallback !== '' ? asset($fallback) : '';
    }
    if (preg_match('#^https?://#', $path)) {
        return $path;
    }
    $segments = array_map('rawurlencode', explode('/', ltrim($path, '/')));
    return url('uploads/' . implode('/', $segments));
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443);
}

/** Ruta de la petición tal como llegó (incluye el prefijo /en si lo tiene). */
function raw_request_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $uri = rawurldecode($uri);
    $base = base_path();
    if ($base !== '' && str_starts_with($uri, $base)) {
        $uri = substr($uri, strlen($base));
    }
    return '/' . ltrim($uri, '/');
}

/** Ruta de la petición SIN el prefijo de idioma (la que entiende el enrutador). */
function request_path(): string
{
    $path = raw_request_path();
    if (preg_match('#^/en(/|$)#', $path)) {
        $path = substr($path, 3);
        return $path === '' ? '/' : $path;
    }
    return $path;
}

function current_url(): string
{
    return absolute_url(request_path());
}

function is_active_path(string $path): bool
{
    $current = rtrim(request_path(), '/') . '/';
    $path = rtrim($path, '/') . '/';
    return $path === '/' ? $current === '/' : str_starts_with($current, $path);
}

/**
 * Redirige a una ruta interna del sitio (nunca a otro dominio).
 * Rechaza "//", barras invertidas y caracteres de control/espacios, que los
 * navegadores podrían interpretar como un dominio externo.
 */
function redirect(string $to, int $code = 302): never
{
    if (!preg_match('#^/(?![/\\\\])[^\\\\\x00-\x20\x7f]*$#', $to)) {
        $to = '/';
    }
    header('Location: ' . url($to), true, $code);
    exit;
}

/** Codifica cada segmento de una ruta para usarla con seguridad en una redirección. */
function encode_path(string $path): string
{
    $segments = array_map('rawurlencode', explode('/', trim($path, '/')));
    $encoded = '/' . implode('/', array_filter($segments, fn ($s) => $s !== ''));
    return $encoded === '/' ? '/' : $encoded . '/';
}

/** Redirección a un dominio externo (p. ej. la pasarela de pago). */
function redirect_external(string $absoluteUrl): never
{
    header('Location: ' . $absoluteUrl, true, 303);
    exit;
}

function back(string $fallback = '/'): never
{
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    // HTTP_HOST incluye el puerto cuando no es el estándar (p. ej. localhost:8080)
    $port = parse_url($ref, PHP_URL_PORT);
    $host = parse_url($ref, PHP_URL_HOST) . ($port ? ':' . $port : '');
    if ($ref && $host === ($_SERVER['HTTP_HOST'] ?? '')) {
        header('Location: ' . $ref, true, 302);
        exit;
    }
    redirect($fallback);
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function wants_json(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
        || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
}

function json_response(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Código de un solo uso (por página) que autoriza los <script> en línea del sitio. */
function csp_nonce(): string
{
    static $nonce = null;
    return $nonce ??= rtrim(base64_encode(random_bytes(16)), '=');
}

/**
 * Ejecuta algo lento (enviar un correo, consultar a Wompi) después de entregar la página, para que nadie espere.
 * En la tarea programada se ejecuta de inmediato. Un error aquí solo queda en el registro.
 */
function after_response(callable $fn): void
{
    static $queue = null;
    if (PHP_SAPI === 'cli') {
        $fn();
        return;
    }
    if ($queue === null) {
        $queue = [];
        register_shutdown_function(static function () use (&$queue): void {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
            if (function_exists('litespeed_finish_request')) {
                litespeed_finish_request();
            } elseif (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            while ($queue) {
                try {
                    array_shift($queue)();
                } catch (Throwable $e) {
                    log_error('after_response: ' . $e->getMessage());
                }
            }
        });
    }
    $queue[] = $fn;
}

/** Motivo por el que una contraseña no se acepta, o null si sirve. */
function password_problem(string $password, int $min = 8): ?string
{
    if (mb_strlen($password) < $min) {
        return __('La contraseña debe tener al menos {n} caracteres.', ['n' => $min]);
    }
    if (strlen($password) > 200 || str_contains($password, "\0")) {
        return __('Esa contraseña no es válida: usa hasta 72 letras, números y signos.');
    }
    // Las primeras que prueba cualquier atacante
    $plain = str_replace('-', '', slugify($password)); // sin tildes, eñes ni signos: “Contraseña-123” = “contrasena123”
    if (preg_match('/^(.)\1*$/u', $password) || in_array($plain, ['12345678', '123456789', '1234567890', '87654321', 'password', 'password1', 'password123',
        'contrasena', 'contrasena1', 'contrasena123', 'qwertyui', 'qwerty123', 'qwertyuiop', 'abcd1234', 'colombia', 'colombia1', 'colombia123', 'medicina', 'medicina123', 'rionegro', 'rionegro123', 'admin123', 'admin1234', 'administrador'], true)) {
        return __('Esa contraseña es muy fácil de adivinar. Elige otra.');
    }
    return null;
}

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

// ---------------------------------------------------------------
// Entrada / salida
// ---------------------------------------------------------------

/** Escapa texto para imprimirlo en HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input(string $key, mixed $default = ''): mixed
{
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;
    if (is_array($value) && !is_array($default)) {
        return $default; // ?q[]=x: se espera texto, no un array
    }
    return is_string($value) ? trim($value) : $value;
}

/** Contraseña o clave enviada en un formulario, tal cual (sin recortar espacios). Si no llega como texto, vacía. */
function post_secret(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

/** Lee un parámetro que debe llegar como array (checkboxes name="campo[]"). */
function input_array(string $key): array
{
    $value = $_POST[$key] ?? $_GET[$key] ?? [];
    return is_array($value) ? $value : [];
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function remember_input(): void
{
    $data = $_POST;
    unset($data['_token']);
    foreach (array_keys($data) as $key) {
        // Nunca guardar contraseñas ni claves en la sesión
        if (preg_match('/password|clave|secret/i', (string) $key)) {
            unset($data[$key]);
        }
    }
    $_SESSION['_old'] = $data;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}

/** Precio en pesos colombianos: $120.000 (español) / $120,000 (inglés). */
function money(float|int|string|null $amount): string
{
    return is_en()
        ? '$' . number_format((float) $amount, 0, '.', ',')
        : '$' . number_format((float) $amount, 0, ',', '.');
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $map = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n', 'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u'];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'item';
}

function excerpt(?string $html, int $length = 160): string
{
    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $length - 1)) . '…';
}

function format_date(?string $date, bool $withTime = false): string
{
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    if (is_en()) {
        $out = date('M j, Y', $ts);
        return $withTime ? $out . ', ' . date('g:i a', $ts) : $out;
    }
    $months = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    $out = date('j', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
    return $withTime ? $out . ', ' . date('g:i a', $ts) : $out;
}

function random_token(int $bytes = 32): string
{
    return bin2hex(random_bytes($bytes));
}

// ---------------------------------------------------------------
// Negocio
// ---------------------------------------------------------------

/** Número de WhatsApp en formato internacional, solo dígitos. */
function whatsapp_number(): string
{
    return preg_replace('/\D+/', '', (string) setting('whatsapp') ?: '573146962940');
}

function whatsapp_link(string $message = ''): string
{
    $message = $message !== '' ? $message : setting_l('whatsapp_message');
    return 'https://wa.me/' . whatsapp_number() . '?text=' . rawurlencode($message);
}

function phone_link(): string
{
    $digits = preg_replace('/\D+/', '', (string) setting('phone') ?: '3146962940');
    return 'tel:+' . (strlen($digits) === 10 ? '57' . $digits : $digits);
}

/** Nombres de los departamentos de Colombia (de app/data/colombia.php, en orden alfabético). */
function colombia_departments(): array
{
    return array_values(Shipping::departments());
}

function log_error(string $message, array $context = []): void
{
    $dir = APP_PATH . '/../storage/logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $file = $dir . '/app-' . date('Y-m') . '.log';
    if (is_file($file) && filesize($file) > 20 * 1024 * 1024) {
        return; // Un error repetido no puede llenar el disco del servidor
    }
    $line = '[' . now() . '] ' . $message . ($context ? ' ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '') . PHP_EOL;
    @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}

// ---------------------------------------------------------------
// Vistas
// ---------------------------------------------------------------

/**
 * Renderiza una plantilla de app/views dentro de un layout.
 * Variables disponibles en el layout: $content, $meta y las de $data.
 */
function view(string $template, array $data = [], ?string $layout = 'layouts/main'): string
{
    $content = render_partial($template, $data);
    if ($layout === null) {
        return $content;
    }
    return render_partial($layout, $data + ['content' => $content]);
}

function render_partial(string $__template, array $__data = []): string
{
    // Nombres con "__": así una vista puede recibir variables llamadas $data, $file o $template
    $__file = APP_PATH . '/views/' . $__template . '.php';
    if (!is_file($__file)) {
        throw new RuntimeException('Vista no encontrada: ' . $__template);
    }
    extract($__data, EXTR_SKIP);
    ob_start();
    try {
        include $__file;
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }
    return ob_get_clean();
}

function partial(string $template, array $data = []): void
{
    echo render_partial('partials/' . $template, $data);
}

function abort(int $code = 404, string $message = ''): never
{
    http_response_code($code);
    if ($code === 404) {
        echo view('errors/404', ['meta' => ['title' => __('Página no encontrada'), 'robots' => 'noindex']]);
    } else {
        echo view('errors/error', ['code' => $code, 'message' => $message, 'meta' => ['title' => 'Error', 'robots' => 'noindex']]);
    }
    exit;
}

/** URL de edición en el panel para un producto o servicio según su tipo. */
function admin_product_url(int|string $id, ?string $type): string
{
    return '/admin/' . ($type === 'servicio' ? 'servicios' : 'productos') . '/' . (int) $id . '/editar/';
}

/** Ícono SVG en línea desde assets/img/icons.svg (sprite). */
function icon(string $name, string $class = ''): string
{
    return '<svg class="icon ' . e($class) . '" aria-hidden="true"><use href="' . asset('img/icons.svg') . '#' . e($name) . '"></use></svg>';
}
