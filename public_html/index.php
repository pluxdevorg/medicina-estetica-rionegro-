<?php
/**
 * Punto de entrada único: todas las URLs pasan por aquí (ver .htaccess).
 */
require __DIR__ . '/app/bootstrap.php';

// Idioma: /en/... = inglés, el resto = español
$rawPath = raw_request_path();
$path = I18n::detect($rawPath);

if (is_en()) {
    // "/en" sin barra final → "/en/"
    if ($rawPath === '/en') {
        header('Location: ' . base_path() . '/en/', true, 301);
        exit;
    }
    // El panel y los recursos no tienen versión en inglés
    if (I18n::isNeutralPath($path)) {
        I18n::set('es');
        redirect($path, 301);
    }
}

$router = new Router();
require APP_PATH . '/routes/admin.php';
require APP_PATH . '/routes/shop.php';
require APP_PATH . '/routes/web.php';   // Debe ir al final: contiene la ruta comodín de tratamientos

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
