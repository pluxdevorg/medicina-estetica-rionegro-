<?php
/**
 * Autenticación de clientes y administradores, y protección CSRF.
 */
final class Auth
{
    private const MAX_ATTEMPTS_EMAIL = 6;  // intentos fallidos permitidos por cuenta DESDE UNA MISMA IP...
    private const MAX_ATTEMPTS_IP = 15;    // ...y en total por dirección IP (así nadie bloquea la cuenta de otra persona)...
    private const WINDOW_MINUTES = 15;     // ...dentro de esta ventana de tiempo
    private const ATTACK_THRESHOLD = 30;   // fallos en una hora contra una cuenta desde cualquier IP: es un ataque repartido
    private const ADMIN_IDLE_SECONDS = 4 * 3600; // el panel se cierra solo tras este tiempo sin uso
    // Hash de una clave aleatoria que nadie conoce: iguala el tiempo de respuesta cuando la cuenta no existe
    private const DUMMY_HASH = '$2y$10$bkukOUmFANCbOwShcifYAeHuIISzscQk/HHR06lr1pEZjzwfe4C2y';

    public static function user(): ?array
    {
        static $user = false;
        if ($user === false) {
            $id = $_SESSION['user_id'] ?? null;
            $user = $id ? db()->fetch('SELECT * FROM users WHERE id = ?', [(int) $id]) : null;
            if ($user && !hash_equals(self::stamp($user), (string) ($_SESSION['auth_stamp'] ?? ''))) {
                $user = null; // Cambió la contraseña o se cerraron las sesiones desde otro dispositivo
            }
            if ($id && !$user) {
                unset($_SESSION['user_id'], $_SESSION['auth_stamp'], $_SESSION['orders_access']);
            }
        }
        return $user ?: null;
    }

    /** Sello de la sesión: cambia (y cierra las sesiones abiertas) si cambian la contraseña, el rol o session_version. */
    private static function stamp(array $user): string
    {
        return hash('sha256', implode('|', [$user['id'], $user['role'], $user['password_hash'], (int) ($user['session_version'] ?? 0)]));
    }

    /** Tras cambiar la propia contraseña: esta sesión sigue abierta y las demás se cierran. */
    public static function keepSession(int $userId): void
    {
        $user = db()->fetch('SELECT * FROM users WHERE id = ?', [$userId]);
        if ($user && $userId === (int) ($_SESSION['user_id'] ?? 0)) {
            session_regenerate_id(true);
            $_SESSION['auth_stamp'] = self::stamp($user);
        }
    }

    /** Cierra la sesión de esta cuenta en los demás dispositivos. */
    public static function closeOtherSessions(int $userId): void
    {
        db()->query('UPDATE users SET session_version = session_version + 1 WHERE id = ?', [$userId]);
        self::keepSession($userId);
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
        $_SESSION['auth_stamp'] = self::stamp($user);
        $_SESSION['admin_seen'] = time();
        if ($user['role'] === 'admin') {
            Audit::log('ingreso', 'Entró al panel', $user);
        }
        db()->update('users', ['last_login_at' => now()], 'id = :id', ['id' => (int) $user['id']]);
        // Favoritos guardados como invitado: pasan a la cuenta (contraseña, código, Google, registro y restablecimiento)
        try {
            Wishlist::mergeGuest((int) $user['id']);
        } catch (Throwable $e) {
            log_error('Wishlist::mergeGuest: ' . $e->getMessage());
        }
        // Pedidos hechos como invitado con el mismo correo: solo si ese correo ya está VERIFICADO
        // (código, Google o restablecimiento de contraseña); el registro con contraseña no lo verifica.
        if (!empty($user['email_verified_at']) && $user['role'] === 'customer') {
            $n = db()->update('orders', ['user_id' => (int) $user['id']], 'user_id IS NULL AND customer_email = :e', ['e' => $user['email']]);
            if ($n > 0) {
                flash('success', $n === 1
                    ? __('Encontramos 1 pedido anterior hecho con tu correo y lo agregamos a tu cuenta.')
                    : __('Encontramos {n} pedidos anteriores hechos con tu correo y los agregamos a tu cuenta.', ['n' => $n]));
            }
        }
    }

    /**
     * Inicio de sesión tras comprobar el correo (código o Google). Marca el correo como verificado.
     * Si la cuenta existía sin verificar (registro con contraseña), se anula esa contraseña: alguien
     * pudo registrar el correo de otra persona antes de que ella lo usara ("pre-secuestro").
     */
    public static function loginVerified(array $user, bool $marketingOptIn = false): void
    {
        $changes = [];
        if (empty($user['email_verified_at'])) {
            $changes['email_verified_at'] = now();
            if ($user['password_hash'] !== '') {
                $changes['password_hash'] = '';
                $changes['reset_token'] = null;
                $changes['reset_expires'] = null;
                flash('info', __('Por seguridad desactivamos tu contraseña anterior. Puedes entrar con código o con Google, o crear una nueva contraseña en Mis datos.'));
            }
        }
        if ($marketingOptIn && empty($user['marketing_opt_in'])) {
            $changes['marketing_opt_in'] = 1;
            $changes['marketing_opt_in_at'] = now();
        }
        if ($changes) {
            db()->update('users', $changes + ['updated_at' => now()], 'id = :id', ['id' => (int) $user['id']]);
            $user = db()->fetch('SELECT * FROM users WHERE id = ?', [(int) $user['id']]) ?: $user;
        }
        self::login($user);
    }

    /** Crea una cuenta de cliente con el correo ya verificado (sin contraseña). */
    public static function createVerifiedCustomer(string $email, string $name, ?string $googleSub = null, bool $marketingOptIn = false): array
    {
        $fallback = ucfirst(preg_replace('/[._\-]+/', ' ', explode('@', $email)[0]) ?: 'Cliente');
        $name = mb_substr(trim($name) !== '' ? trim($name) : $fallback, 0, 150);
        try {
            $id = db()->insert('users', [
            'name' => $name,
            'email' => $email,
            'password_hash' => '',
            'google_sub' => $googleSub,
            'email_verified_at' => now(),
            'marketing_opt_in' => $marketingOptIn ? 1 : 0,
            'marketing_opt_in_at' => $marketingOptIn ? now() : null,
            'role' => 'customer',
            'created_at' => now(),
            ]);
        } catch (PDOException $e) {
            // Dos ingresos a la vez con el mismo correo: gana el primero y ambos entran a la misma cuenta
            if ((string) $e->getCode() === '23000' && ($existing = db()->fetch("SELECT * FROM users WHERE email = ? AND role = 'customer'", [$email]))) {
                return $existing;
            }
            throw $e;
        }
        Mailer::sendTemplate($email, __('Te damos la bienvenida a Medicina Estética Rionegro'), 'welcome', ['name' => $name]);
        return db()->fetch('SELECT * FROM users WHERE id = ?', [$id]);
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
        $email = mb_substr(mb_strtolower(trim($email)), 0, 190);
        $tooMany = __('Demasiados intentos fallidos. Espera unos minutos e inténtalo de nuevo.');
        if (self::tooManyAttempts($email)) {
            return $tooMany;
        }
        // El intento se anota ANTES de comprobar la clave y se vuelve a contar: muchas peticiones
        // enviadas al mismo tiempo no pueden probar más claves que el límite
        db()->insert('login_attempts', ['ip' => client_ip(), 'email' => $email, 'created_at' => now()]);
        if (self::tooManyAttempts($email, 1)) {
            return $tooMany;
        }
        $user = db()->fetch('SELECT * FROM users WHERE email = ?', [$email]);
        $hash = $user && $user['password_hash'] !== '' ? $user['password_hash'] : self::DUMMY_HASH;
        $valid = strlen($password) <= 200 && !str_contains($password, "\0") && password_verify($password, $hash) && $user && $hash === $user['password_hash'];
        if (!$valid || ($requiredRole !== null && $user['role'] !== $requiredRole)) {
            if ($user && $user['role'] === 'admin') {
                Audit::log('ingreso_fallido', 'Contraseña incorrecta', $user);
            }
            return __('Correo o contraseña incorrectos.');
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $user['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            db()->update('users', ['password_hash' => $user['password_hash']], 'id = :id', ['id' => $user['id']]);
        }
        // Solo se limpian los intentos de ESTA cuenta desde ESTA IP; el resto vence solo
        db()->delete('login_attempts', 'email = :email AND ip = :ip', ['email' => $email, 'ip' => client_ip()]);
        return $user;
    }

    /** $own = intentos de esta misma petición ya anotados (para que no cuenten contra ella). */
    private static function tooManyAttempts(string $email, int $own = 0): bool
    {
        $since = date('Y-m-d H:i:s', time() - self::WINDOW_MINUTES * 60);
        db()->delete('login_attempts', 'created_at < :d', ['d' => date('Y-m-d H:i:s', time() - 86400)]);
        $byIp = (int) db()->fetchColumn('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at >= ?', [client_ip(), $since]);
        $byEmail = (int) db()->fetchColumn('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND created_at >= ?', [$email, client_ip(), $since]);
        if ($byIp - $own >= self::MAX_ATTEMPTS_IP || $byEmail - $own >= self::MAX_ATTEMPTS_EMAIL) {
            return true;
        }
        // Ataque repartido entre muchas direcciones: cada una queda con un solo intento. La persona
        // dueña de la cuenta entra normalmente si escribe bien su clave.
        if ($byEmail - $own < 1) {
            return false;
        }
        return (int) db()->fetchColumn('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND created_at >= ?', [$email, date('Y-m-d H:i:s', time() - 3600)]) >= self::ATTACK_THRESHOLD;
    }

    /**
     * Límite por IP para formularios públicos (registro, recuperar contraseña).
     * Reutiliza login_attempts con ip = "<bucket>:<ip>" (no cuenta para el límite de inicio de sesión).
     * Devuelve true si aún puede intentar (y registra el intento) o false si superó $max en $windowMinutes.
     */
    public static function throttle(string $bucket, int $max, int $windowMinutes = 60, ?string $subject = null): bool
    {
        // Con $subject (p. ej. un correo) el límite es por ese valor, sin importar la IP
        $key = substr($bucket . ':' . ($subject !== null ? md5(mb_strtolower($subject)) : client_ip()), 0, 45);
        db()->delete('login_attempts', 'created_at < :d', ['d' => date('Y-m-d H:i:s', time() - 86400)]);
        $count = fn (): int => (int) db()->fetchColumn(
            'SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at >= ?',
            [$key, date('Y-m-d H:i:s', time() - $windowMinutes * 60)]
        );
        if ($count() >= $max) {
            return false;
        }
        db()->insert('login_attempts', ['ip' => $key, 'email' => null, 'created_at' => now()]);
        return $count() <= $max; // Se cuenta de nuevo: peticiones simultáneas no superan el límite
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
        if (time() - (int) ($_SESSION['admin_seen'] ?? 0) > self::ADMIN_IDLE_SECONDS) {
            unset($_SESSION['user_id'], $_SESSION['auth_stamp']);
            $_SESSION['intended'] = request_path();
            flash('info', 'Cerramos el panel por inactividad. Ingresa de nuevo.');
            redirect('/admin/ingresar/');
        }
        $_SESSION['admin_seen'] = time();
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
