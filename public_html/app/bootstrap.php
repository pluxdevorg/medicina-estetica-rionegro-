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
    if (!headers_sent()) {
        http_response_code(500);
    }
    if ($debug) {
        echo '<pre style="padding:20px;white-space:pre-wrap">' . e((string) $e) . '</pre>';
        return;
    }
    try {
        echo view('errors/error', ['code' => 500, 'message' => '', 'meta' => ['title' => 'Error', 'robots' => 'noindex']]);
    } catch (Throwable) {
        echo '<h1>Lo sentimos, ocurrió un error.</h1><p>Por favor intenta de nuevo en unos minutos.</p>';
    }
});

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
