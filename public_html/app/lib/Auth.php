<?php
/**
 * Autenticación de clientes y administradores, y protección CSRF.
 */
final class Auth
{
    private const MAX_ATTEMPTS_EMAIL = 6;  // intentos fallidos permitidos por cuenta DESDE UNA MISMA IP...
    private const MAX_ATTEMPTS_IP = 15;    // ...y en total por dirección IP (así nadie bloquea la cuenta de otra persona)...
    private const WINDOW_MINUTES = 15;     // ...dentro de esta ventana de tiempo

    public static function user(): ?array
    {
        static $user = false;
        if ($user === false) {
            $id = $_SESSION['user_id'] ?? null;
            $user = $id ? db()->fetch('SELECT * FROM users WHERE id = ?', [(int) $id]) : null;
            if ($id && !$user) {
                unset($_SESSION['user_id']);
            }
        }
        return $user ?: null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        db()->update('users', ['last_login_at' => now()], 'id = :id', ['id' => (int) $user['id']]);
    }

    public static function logout(): void
    {
        $cart = $_SESSION['cart'] ?? null;
        $_SESSION = [];
        session_regenerate_id(true);
        if ($cart) {
            $_SESSION['cart'] = $cart;
        }
    }

    /** Verifica credenciales con límite de intentos por IP. Devuelve el usuario o un mensaje de error. */
    public static function attempt(string $email, string $password, ?string $requiredRole = null): array|string
    {
        $email = mb_strtolower(trim($email));
        if (self::tooManyAttempts($email)) {
            return __('Demasiados intentos fallidos. Espera unos minutos e inténtalo de nuevo.');
        }
        $user = db()->fetch('SELECT * FROM users WHERE email = ?', [$email]);
        $valid = $user && password_verify($password, $user['password_hash']);
        if (!$valid || ($requiredRole !== null && $user['role'] !== $requiredRole)) {
            db()->insert('login_attempts', ['ip' => client_ip(), 'email' => mb_substr($email, 0, 190), 'created_at' => now()]);
            return __('Correo o contraseña incorrectos.');
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            db()->update('users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], 'id = :id', ['id' => $user['id']]);
        }
        // Solo se limpian los intentos de ESTA cuenta desde ESTA IP; el resto vence solo
        db()->delete('login_attempts', 'email = :email AND ip = :ip', ['email' => $email, 'ip' => client_ip()]);
        return $user;
    }

    private static function tooManyAttempts(string $email): bool
    {
        $since = date('Y-m-d H:i:s', time() - self::WINDOW_MINUTES * 60);
        db()->delete('login_attempts', 'created_at < :d', ['d' => date('Y-m-d H:i:s', time() - 86400)]);
        $byIp = (int) db()->fetchColumn('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at >= ?', [client_ip(), $since]);
        $byEmail = (int) db()->fetchColumn('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND created_at >= ?', [$email, client_ip(), $since]);
        return $byIp >= self::MAX_ATTEMPTS_IP || $byEmail >= self::MAX_ATTEMPTS_EMAIL;
    }

    /**
     * Límite por IP para formularios públicos (registro, recuperar contraseña).
     * Reutiliza login_attempts con ip = "<bucket>:<ip>" (no cuenta para el límite de inicio de sesión).
     * Devuelve true si aún puede intentar (y registra el intento) o false si superó $max en $windowMinutes.
     */
    public static function throttle(string $bucket, int $max, int $windowMinutes = 60): bool
    {
        $key = substr($bucket . ':' . client_ip(), 0, 45);
        db()->delete('login_attempts', 'created_at < :d', ['d' => date('Y-m-d H:i:s', time() - 86400)]);
        $count = (int) db()->fetchColumn(
            'SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at >= ?',
            [$key, date('Y-m-d H:i:s', time() - $windowMinutes * 60)]
        );
        if ($count >= $max) {
            return false;
        }
        db()->insert('login_attempts', ['ip' => $key, 'email' => null, 'created_at' => now()]);
        return true;
    }

    public static function requireLogin(): array
    {
        $user = self::user();
        if (!$user) {
            $_SESSION['intended'] = request_path();
            flash('info', __('Inicia sesión para continuar.'));
            redirect('/mi-cuenta/ingresar/');
        }
        return $user;
    }

    public static function requireAdmin(): array
    {
        $user = self::user();
        if (!$user || $user['role'] !== 'admin') {
            $_SESSION['intended'] = request_path();
            redirect('/admin/ingresar/');
        }
        return $user;
    }

    // ----------------------------------------------------------- CSRF

    public static function csrfToken(): string
    {
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = random_token(32);
        }
        return $_SESSION['_token'];
    }

    public static function verifyCsrf(): void
    {
        $token = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!is_string($token) || !hash_equals(self::csrfToken(), $token)) {
            if (wants_json()) {
                json_response(['ok' => false, 'message' => __('La sesión expiró. Recarga la página.')], 419);
            }
            flash('error', __('Tu sesión expiró. Por favor intenta de nuevo.'));
            back();
        }
    }
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Auth::csrfToken()) . '">';
}

function auth_user(): ?array
{
    return Auth::user();
}
