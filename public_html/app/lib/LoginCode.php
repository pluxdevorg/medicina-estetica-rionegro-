<?php
/**
 * "Entrar con código": código de 6 dígitos enviado por correo (sin contraseña).
 *
 * - Solo se guarda un hash (HMAC con sal por código); el código nunca se escribe en la BD.
 * - Vence en 10 minutos, es de un solo uso y se invalida tras 5 intentos fallidos.
 * - Reenvío: mínimo 60 s entre códigos para un mismo correo; máximo 5 códigos por hora por correo.
 */
final class LoginCode
{
    public const TTL_MINUTES = 10;
    public const MAX_ATTEMPTS = 5;
    public const RESEND_SECONDS = 60;
    public const MAX_PER_HOUR_EMAIL = 5;

    /** Segundos que faltan para poder pedir otro código a este correo (0 = ya puede). */
    public static function cooldown(string $email): int
    {
        $last = db()->fetchColumn('SELECT created_at FROM login_codes WHERE email = ? ORDER BY id DESC LIMIT 1', [$email]);
        if (!$last) {
            return 0;
        }
        return max(0, self::RESEND_SECONDS - (time() - strtotime((string) $last)));
    }

    /**
     * Genera y envía un código. Devuelve 'sent', 'cooldown' o 'limit'.
     * La respuesta no depende de si el correo tiene cuenta. Con $isAdmin no se envía ningún código (el generado no
     * lo conoce nadie): el correo explica que esa cuenta entra con su contraseña.
     */
    public static function issue(string $email, bool $isAdmin = false): string
    {
        db()->delete('login_codes', 'created_at < :d', ['d' => date('Y-m-d H:i:s', time() - 86400)]);
        if (self::cooldown($email) > 0) {
            return 'cooldown';
        }
        if (!Auth::throttle('lce', self::MAX_PER_HOUR_EMAIL, 60, $email)) {
            return 'limit';
        }
        // Un solo código válido por correo: los anteriores quedan invalidados
        db()->update('login_codes', ['used_at' => now()], 'email = :e AND used_at IS NULL', ['e' => $email]);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $salt = bin2hex(random_bytes(16));
        db()->insert('login_codes', [
            'email' => $email,
            'salt' => $salt,
            'code_hash' => hash_hmac('sha256', $code, $salt),
            'attempts' => 0,
            'ip' => client_ip(),
            'expires_at' => date('Y-m-d H:i:s', time() + self::TTL_MINUTES * 60),
            'created_at' => now(),
        ]);
        if ($isAdmin) {
            Mailer::sendTemplate($email, 'Ingreso al panel administrativo', 'admin-access');
            return 'sent';
        }
        Mailer::sendTemplate($email, __('Tu código para ingresar: {code}', ['code' => $code]), 'login-code', ['code' => $code, 'minutes' => self::TTL_MINUTES]);
        return 'sent';
    }

    /**
     * Comprueba el código. Devuelve true si es correcto (y lo consume), o un entero con los
     * intentos restantes (0 = código invalidado o inexistente: debe pedir uno nuevo).
     */
    public static function verify(string $email, string $code): bool|int
    {
        $row = db()->fetch(
            'SELECT * FROM login_codes WHERE email = ? AND used_at IS NULL AND expires_at > ? ORDER BY id DESC LIMIT 1',
            [$email, now()]
        );
        if (!$row) {
            return 0;
        }
        // El intento se cuenta ANTES de comparar y de forma atómica (evita carreras entre peticiones)
        $counted = db()->query(
            'UPDATE login_codes SET attempts = attempts + 1 WHERE id = ? AND used_at IS NULL AND attempts < ?',
            [$row['id'], self::MAX_ATTEMPTS]
        )->rowCount();
        if ($counted !== 1) {
            return 0;
        }
        $attempts = (int) $row['attempts'] + 1;
        $ok = hash_equals((string) $row['code_hash'], hash_hmac('sha256', $code, (string) $row['salt']));
        if ($ok) {
            // Consumir: solo una petición puede ganar
            return db()->update('login_codes', ['used_at' => now()], 'id = :id AND used_at IS NULL', ['id' => $row['id']]) === 1 ? true : 0;
        }
        if ($attempts >= self::MAX_ATTEMPTS) {
            db()->update('login_codes', ['used_at' => now()], 'id = :id', ['id' => $row['id']]);
            return 0;
        }
        return self::MAX_ATTEMPTS - $attempts;
    }
}
