<?php
/**
 * Arranque de la aplicación: configuración, errores, sesión y librerías.
 */
declare(strict_types=1);

define('APP_PATH', __DIR__);
define('PUBLIC_PATH', dirname(__DIR__));

if (PHP_VERSION_ID < 80100) {
    http_response_code(500);
    exit('Este sitio requiere PHP 8.1 o superior. En Hostinger: hPanel → Avanzado → Configuración de PHP.');
}

$configFile = APP_PATH . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Falta el archivo app/config.php. Copia app/config.sample.php como app/config.php y completa los datos de la base de datos.');
}
$GLOBALS['__config'] = require $configFile;

require APP_PATH . '/lib/helpers.php';
require APP_PATH . '/lib/Env.php';
require APP_PATH . '/lib/I18n.php';
require APP_PATH . '/lib/Database.php';
require APP_PATH . '/lib/Router.php';
require APP_PATH . '/lib/Auth.php';
require APP_PATH . '/lib/Audit.php';
require APP_PATH . '/lib/Variants.php';
require APP_PATH . '/lib/Cart.php';
require APP_PATH . '/lib/Coupons.php';
require APP_PATH . '/lib/Shipping.php';
require APP_PATH . '/lib/Wishlist.php';
require APP_PATH . '/lib/Reviews.php';
require APP_PATH . '/lib/Mailer.php';
require APP_PATH . '/lib/LoginCode.php';
require APP_PATH . '/lib/GoogleLogin.php';
require APP_PATH . '/lib/Upload.php';
require APP_PATH . '/lib/HtmlSanitizer.php';
require APP_PATH . '/lib/Wompi.php';
require APP_PATH . '/lib/Orders.php';
require APP_PATH . '/lib/Content.php';
require APP_PATH . '/lib/GoogleReviews.php';
require APP_PATH . '/lib/BodyMap.php';
require APP_PATH . '/lib/SiteImages.php';
require APP_PATH . '/lib/Clinic.php';
require APP_PATH . '/lib/Backup.php';

date_default_timezone_set((string) config('timezone', 'America/Bogota'));
mb_internal_encoding('UTF-8');

// Texto recibido con codificación inválida (p. ej. Latin-1 desde un robot o una herramienta mal
// configurada): se limpia aquí para que nunca llegue así a la base de datos (MySQL lo rechaza con un error 500).
$scrubInput = static function (&$value): void {
    if (is_string($value) && !mb_check_encoding($value, 'UTF-8')) {
        $value = mb_scrub($value, 'UTF-8');
    }
};
array_walk_recursive($_GET, $scrubInput);
array_walk_recursive($_POST, $scrubInput);
unset($scrubInput);

// ----------------------------------------------------------- Errores
$debug = (bool) config('debug', false);
error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');

set_exception_handler(function (Throwable $e) use ($debug) {
    log_error(get_class($e) . ': ' . $e->getMessage(), ['file' => $e->getFile() . ':' . $e->getLine()]);
    $down = $e instanceof DatabaseDownException;
    if (!headers_sent()) {
        http_response_code($down ? 503 : 500);
        if ($down) {
            header('Retry-After: 60'); // Google y Wompi saben que deben volver a intentarlo
        }
    }
    if ($debug) {
        echo '<pre style="padding:20px;white-space:pre-wrap">' . e((string) $e) . '</pre>';
        return;
    }
    if ($down) {
        echo '<!DOCTYPE html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Volvemos en un momento</title>'
            . '<body style="margin:0;min-height:100vh;display:grid;place-items:center;background:#fcf6f4;color:#541f5c;font-family:Georgia,serif;text-align:center"><div style="padding:24px"><h1 style="font-weight:normal">Volvemos en un momento</h1>'
            . '<p style="font-family:Arial,sans-serif;color:#715675">Estamos teniendo un problema técnico. Intenta de nuevo en un minuto o escríbenos por <a style="color:#b5476d" href="https://wa.me/573146962940">WhatsApp</a>.</p></div></body></html>';
        return;
    }
    try {
        echo view('errors/error', ['code' => 500, 'message' => '', 'meta' => ['title' => 'Error', 'robots' => 'noindex']]);
    } catch (Throwable) {
        echo '<h1>Lo sentimos, ocurrió un error.</h1><p>Por favor intenta de nuevo en unos minutos.</p>';
    }
});

// ----------------------------------------------------------- HTTPS
// Si la dirección pública es https, nadie navega por http (las llaves de sesión viajarían sin cifrar).
// Solo GET/HEAD: un POST redirigido perdería sus datos (p. ej. las notificaciones de Wompi).
if (PHP_SAPI !== 'cli' && str_starts_with((string) config('app_url', ''), 'https://') && !is_https()
    && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    header('Location: https://' . parse_url((string) config('app_url'), PHP_URL_HOST) . preg_replace('/[\x00-\x20\x7f]/', '', '/' . ltrim((string) ($_SERVER['REQUEST_URI'] ?? '/'), '/')), true, 301);
    exit;
}

// ----------------------------------------------------------- Sesión
if (PHP_SAPI === 'cli') {
    $_SESSION = []; // Tareas programadas (app/cron.php): no hay navegador
} elseif (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('ne_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => base_path() . '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_maxlifetime', '86400');
    session_start();
}

// Datos del formulario anterior: disponibles solo durante una petición
if (isset($_SESSION['_old_next'])) {
    unset($_SESSION['_old_next']);
    unset($_SESSION['_old']);
} elseif (isset($_SESSION['_old'])) {
    $_SESSION['_old_next'] = true;
}

// ----------------------------------------------------------- Cabeceras de seguridad
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header_remove('X-Powered-By');
if (PHP_SAPI !== 'cli') {
    if (is_https()) {
        header('Strict-Transport-Security: max-age=15552000');
    }
    // Solo se ejecutan los scripts propios (archivos del sitio o con el código de un solo uso de csp_nonce()).
    // Si algún día se cuela código en un texto, el navegador no lo ejecuta.
    header('Content-Security-Policy: ' . implode('; ', array_filter([
        "default-src 'self'",
        "base-uri 'self'",
        "object-src 'none'",
        "frame-ancestors 'self'",
        "script-src 'self' 'nonce-" . csp_nonce() . "' https://www.googletagmanager.com https://connect.facebook.net",
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
        "font-src 'self' data: https://fonts.gstatic.com",
        "img-src 'self' data: blob: https:",
        "connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://www.facebook.com https://connect.facebook.net",
        'frame-src https://maps.google.com https://www.google.com',
        // Los formularios de pago, Google y WhatsApp terminan en una redirección a estos dominios
        "form-action 'self' https://checkout.wompi.co https://accounts.google.com https://wa.me https://api.whatsapp.com https://web.whatsapp.com",
        is_https() ? 'upgrade-insecure-requests' : '',
    ])));
}
