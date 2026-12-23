<?php
/**
 * Tarea programada: copia diaria de la base, y vuelve a consultar en Wompi los pagos sin resolver y cancela los pedidos vencidos.
 * Solo funciona desde el servidor (nunca desde el navegador).
 *
 * Hostinger: hPanel → Avanzado → Cron Jobs, cada 10 minutos:
 *   /usr/bin/php /home/USUARIO/domains/TU-DOMINIO/public_html/app/cron.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/bootstrap.php';

// Una sola ejecución a la vez
$lock = fopen(sys_get_temp_dir() . '/ne-cron-' . md5(__DIR__) . '.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    exit("Ya hay una ejecución en curso.\n");
}
$stats = Wompi::reconcile();
Orders::expireStale();
save_setting('last_cron_run', now());
// Una vez al día: copia de seguridad y limpieza. Si falla, los pagos ya quedaron revisados
$backup = null;
try {
    if ($backup = Backup::daily()) {
        Backup::cleanup();
    }
} catch (Throwable $e) {
    log_error('Copia de seguridad: ' . $e->getMessage());
    echo 'No se pudo hacer la copia de seguridad: ' . $e->getMessage() . "\n";
}
echo now() . ' · pagos revisados: ' . $stats['revisados'] . ' · con cambios: ' . $stats['resueltos'] . ($stats['error'] ? ' · Wompi no respondió' : '') . "\n";
