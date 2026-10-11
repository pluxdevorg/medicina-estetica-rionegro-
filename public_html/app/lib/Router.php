<?php
/**
 * Enrutador sencillo: asocia métodos + rutas con funciones.
 * Las rutas admiten parámetros: '/producto/{slug}/'.
 * Todas las URLs canónicas terminan en "/" (igual que el sitio en WordPress).
 */
final class Router
{
    private array $routes = [];

    public function get(string $pattern, callable $handler): void
    {
        $this->add(['GET', 'HEAD'], $pattern, $handler);
    }

    public function post(string $pattern, callable $handler): void
    {
        $this->add(['POST'], $pattern, $handler);
    }

    public function any(string $pattern, callable $handler): void
    {
        $this->add(['GET', 'HEAD', 'POST'], $pattern, $handler);
    }

    private function add(array $methods, string $pattern, callable $handler): void
    {
        $pattern = '/' . trim($pattern, '/');
        $regex = preg_replace_callback('/\{([a-z_]+)(\*)?\}/', function ($m) {
            return '(?P<' . $m[1] . '>' . (isset($m[2]) && $m[2] === '*' ? '.+' : '[^/]+') . ')';
        }, $pattern);
        $this->routes[] = ['methods' => $methods, 'regex' => '#^' . $regex . '/?$#u', 'handler' => $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $normalized = '/' . trim($path, '/');

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $normalized, $m)) {
                continue;
            }
            if (!in_array($method, $route['methods'], true)) {
                continue;
            }
            // Redirección 301 a la versión con "/" final (mismo formato que WordPress)
            if ($method === 'GET' && $normalized !== '/' && !str_ends_with($path, '/') && !preg_match('/\.[a-z0-9]{2,4}$/i', $path)) {
                $qs = $_SERVER['QUERY_STRING'] ?? '';
                redirect(encode_path($normalized) . ($qs !== '' ? '?' . str_replace(["\r", "\n"], '', $qs) : ''), 301);
            }
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            $result = ($route['handler'])($params);
            if (is_string($result)) {
                echo $result;
            }
            return;
        }
        abort(404);
    }
}
