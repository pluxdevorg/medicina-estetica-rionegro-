<?php
/**
 * Copia diaria de la base de datos: /respaldos/ junto a public_html (no se puede abrir desde el navegador).
 * La hace app/cron.php. Para restaurar: descomprimir el archivo e importarlo en phpMyAdmin (ver README).
 */
final class Backup
{
    private const KEEP_DAYS = 14;
    /** Tablas de uso momentáneo: se copia su estructura, no su contenido. */
    private const SKIP_ROWS = ['login_attempts', 'login_codes'];

    public static function dir(): string
    {
        return dirname(PUBLIC_PATH) . '/respaldos';
    }

    /** Última copia automática: ['file', 'time', 'bytes'] o null. */
    public static function last(): ?array
    {
        $files = glob(self::dir() . '/auto-*.sql.gz') ?: [];
        if (!$files) {
            return null;
        }
        rsort($files);
        return ['file' => basename($files[0]), 'time' => (int) filemtime($files[0]), 'bytes' => (int) filesize($files[0])];
    }

    /** Hace la copia del día si aún no existe. Devuelve el nombre del archivo o null si no hacía falta. */
    public static function daily(): ?string
    {
        if (db()->driver() !== 'mysql') {
            return null;
        }
        $dir = self::dir();
        if (!is_dir($dir) && !@mkdir($dir, 0700, true)) {
            throw new RuntimeException('No se pudo crear la carpeta de copias de seguridad.');
        }
        $file = $dir . '/auto-' . date('Y-m-d') . '.sql.gz';
        if (is_file($file)) {
            return null;
        }
        $tmp = $file . '.tmp';
        self::dump($tmp);
        chmod($tmp, 0600);
        rename($tmp, $file); // Con su nombre final solo cuando está completa
        foreach (glob($dir . '/auto-*.sql.gz') ?: [] as $old) {
            if (preg_match('/auto-(\d{4}-\d{2}-\d{2})\.sql\.gz$/', $old, $m) && strtotime($m[1]) < time() - self::KEEP_DAYS * 86400) {
                @unlink($old);
            }
        }
        return basename($file);
    }

    private static function dump(string $path): void
    {
        $pdo = db()->pdo();
        $gz = gzopen($path, 'wb6');
        if (!$gz) {
            throw new RuntimeException('No se pudo escribir la copia de seguridad.');
        }
        $write = function (string $text) use ($gz): void {
            if (gzwrite($gz, $text) !== strlen($text)) {
                throw new RuntimeException('Se interrumpió la copia de seguridad (¿disco lleno?).');
            }
        };
        // Foto única de todas las tablas: un pedido y sus artículos siempre quedan juntos
        $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        $pdo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT');
        try {
            $write("-- Copia de seguridad del " . now() . "\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET sql_mode='NO_AUTO_VALUE_ON_ZERO';\n");
            foreach ($pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_NUM) as [$table]) {
                $q = '`' . str_replace('`', '``', $table) . '`';
                $write("\nDROP TABLE IF EXISTS $q;\n" . $pdo->query("SHOW CREATE TABLE $q")->fetch(PDO::FETCH_NUM)[1] . ";\n");
                if (in_array($table, self::SKIP_ROWS, true)) {
                    continue;
                }
                $batch = [];
                foreach ($pdo->query("SELECT * FROM $q", PDO::FETCH_NUM) as $row) {
                    $batch[] = '(' . implode(',', array_map(fn ($v) => $v === null ? 'NULL' : (is_int($v) || is_float($v) ? (string) $v : $pdo->quote((string) $v)), $row)) . ')';
                    if (count($batch) === 100) {
                        $write("INSERT INTO $q VALUES " . implode(",\n", $batch) . ";\n");
                        $batch = [];
                    }
                }
                if ($batch) {
                    $write("INSERT INTO $q VALUES " . implode(",\n", $batch) . ";\n");
                }
            }
            $write("\nSET FOREIGN_KEY_CHECKS=1;\n-- Fin de la copia\n");
        } finally {
            $pdo->exec('COMMIT');
            gzclose($gz);
        }
    }

    /** Limpieza de datos que ya no hacen falta: registros viejos, códigos e intentos de ingreso. */
    public static function cleanup(): void
    {
        foreach (glob(APP_PATH . '/../storage/logs/*.log') ?: [] as $log) {
            // Los correos guardados en modo de pruebas contienen datos personales y enlaces: una semana
            $days = str_starts_with(basename($log), 'mail-') ? 7 : 180;
            if (filemtime($log) < time() - $days * 86400) {
                @unlink($log);
            }
        }
        $ago = fn (int $days) => date('Y-m-d H:i:s', time() - $days * 86400);
        db()->delete('login_attempts', 'created_at < :d', ['d' => $ago(1)]);
        db()->delete('login_codes', 'created_at < :d', ['d' => $ago(1)]);
        db()->delete('admin_log', 'created_at < :d', ['d' => $ago(365)]);
        db()->query('UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE reset_expires < ?', [$ago(1)]);
    }
}
