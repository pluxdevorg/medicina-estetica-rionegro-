<?php
/**
 * Variables de entorno: credenciales que no deben estar en el código, en Git ni en la base de datos.
 *
 * Orden de búsqueda:
 *  1. Variables reales del servidor (si el hosting permite definirlas).
 *  2. Archivo ".env" UN NIVEL POR ENCIMA de public_html (no se puede abrir desde el navegador).
 *     En Hostinger: domains/TU-DOMINIO/.env
 *
 * El archivo es de texto, una variable por línea: NOMBRE=valor. Plantilla: .env.example
 */
final class Env
{
    private static ?array $file = null;

    public static function path(): string
    {
        return dirname(PUBLIC_PATH) . '/.env';
    }

    public static function get(string $name, string $default = ''): string
    {
        $value = $_SERVER[$name] ?? getenv($name);
        // Las cabeceras HTTP llegan como HTTP_*: nunca pueden suplantar una variable
        if (is_string($value) && trim($value) !== '' && !str_starts_with($name, 'HTTP_')) {
            return trim($value);
        }
        $value = self::file()[$name] ?? '';
        return $value !== '' ? $value : $default;
    }

    private static function file(): array
    {
        if (self::$file !== null) {
            return self::$file;
        }
        self::$file = [];
        $path = self::path();
        // "@": con open_basedir PHP avisa en vez de responder false
        $lines = @is_readable($path) ? @file($path, FILE_IGNORE_NEW_LINES) : false;
        foreach ($lines ?: [] as $line) {
            $line = trim(preg_replace('/^\xEF\xBB\xBF/', '', $line));
            if ($line === '' || $line[0] === '#' || !preg_match('/^(?:export\s+)?([A-Z][A-Z0-9_]*)\s*=\s*(.*)$/', $line, $m)) {
                continue;
            }
            $value = trim($m[2]);
            if (preg_match('/^(["\'])(.*)\1$/', $value, $q)) {
                $value = $q[2];
            }
            self::$file[$m[1]] = trim($value);
        }
        return self::$file;
    }
}
