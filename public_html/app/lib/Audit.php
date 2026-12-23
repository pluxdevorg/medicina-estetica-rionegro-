<?php
/**
 * Registro de actividad del panel: quién hizo qué y cuándo (ingresos, ajustes, precios, bajas, exportaciones).
 * Los cambios de cada pedido quedan además en su propio historial. Nunca guarda claves ni sus valores.
 */
final class Audit
{
    public static function log(string $action, string $detail, ?array $user = null): void
    {
        try {
            $user ??= auth_user();
            db()->insert('admin_log', [
                'user_id' => $user ? (int) $user['id'] : null,
                'user_name' => mb_substr((string) ($user['name'] ?? 'Sistema'), 0, 150),
                'action' => mb_substr($action, 0, 40),
                'detail' => mb_substr($detail, 0, 500),
                'ip' => PHP_SAPI === 'cli' ? null : client_ip(),
                'created_at' => now(),
            ]);
        } catch (Throwable $e) {
            log_error('Audit: ' . $e->getMessage()); // El registro nunca impide trabajar
        }
    }
}
