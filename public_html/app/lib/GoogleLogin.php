<?php
/**
 * "Continuar con Google": OpenID Connect, flujo de código de autorización en el servidor
 * (sin SDK de JavaScript), con state, PKCE (S256) y nonce.
 *
 * El id_token llega directamente desde el endpoint de token de Google por TLS, así que no se
 * verifica su firma (permitido por la especificación OIDC en ese caso), pero sí sus datos:
 * emisor, audiencia, vencimiento, nonce y correo verificado.
 */
final class GoogleLogin
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const STATE_TTL = 600;

    public static function configured(): bool
    {
        return trim((string) setting('google_client_id')) !== '' && trim((string) setting('google_client_secret')) !== '';
    }

    /** URI de redirección exacta que se registra en Google Cloud (sin prefijo de idioma). */
    public static function redirectUri(): string
    {
        return absolute_url('/mi-cuenta/ingresar/google/callback/', 'es');
    }

    private static function b64url(string $bin): string
    {
        return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
    }

    /** Guarda state/PKCE/nonce en la sesión y devuelve la URL de autorización de Google. */
    public static function authorizationUrl(bool $marketingOptIn = false): string
    {
        $state = random_token(24);
        $verifier = self::b64url(random_bytes(48));
        $nonce = random_token(16);
        $_SESSION['google_oauth'] = [
            'state' => hash('sha256', $state),
            'verifier' => $verifier,
            'nonce' => $nonce,
            'time' => time(),
            'lang' => I18n::get(),
            'optin' => $marketingOptIn,
        ];
        return self::AUTH_URL . '?' . http_build_query([
            'response_type' => 'code',
            'client_id' => trim((string) setting('google_client_id')),
            'redirect_uri' => self::redirectUri(),
            'scope' => 'openid email profile',
            'state' => $state,
            'nonce' => $nonce,
            'code_challenge' => self::b64url(hash('sha256', $verifier, true)),
            'code_challenge_method' => 'S256',
            'prompt' => 'select_account',
        ], '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * Procesa la respuesta de Google. Devuelve ['email','name','sub','optin'] o un
     * mensaje de error (string). El state es de un solo uso.
     */
    public static function handleCallback(array $query): array|string
    {
        $saved = $_SESSION['google_oauth'] ?? null;
        unset($_SESSION['google_oauth']); // un solo uso, pase lo que pase
        if (!is_array($saved) || time() - (int) $saved['time'] > self::STATE_TTL) {
            return __('La sesión con Google expiró. Inténtalo de nuevo.');
        }
        $state = $query['state'] ?? '';
        if (!is_string($state) || $state === '' || !hash_equals((string) $saved['state'], hash('sha256', $state))) {
            return __('No pudimos validar la respuesta de Google. Inténtalo de nuevo.');
        }
        I18n::set((string) $saved['lang']);
        if (isset($query['error'])) {
            return $query['error'] === 'access_denied'
                ? __('Cancelaste el ingreso con Google. Puedes intentarlo de nuevo o usar un código por correo.')
                : __('Google no pudo completar el ingreso. Inténtalo de nuevo o usa un código por correo.');
        }
        $code = $query['code'] ?? '';
        if (!is_string($code) || $code === '') {
            return __('Google no pudo completar el ingreso. Inténtalo de nuevo o usa un código por correo.');
        }

        $clientId = trim((string) setting('google_client_id'));
        $response = self::post(self::TOKEN_URL, [
            'code' => $code,
            'client_id' => $clientId,
            'client_secret' => trim((string) setting('google_client_secret')),
            'redirect_uri' => self::redirectUri(),
            'grant_type' => 'authorization_code',
            'code_verifier' => $saved['verifier'],
        ]);
        if (!$response || empty($response['id_token'])) {
            log_error('Google OAuth: respuesta sin id_token', ['error' => $response['error'] ?? 'sin respuesta']);
            return __('No pudimos conectar con Google. Inténtalo de nuevo o usa un código por correo.');
        }
        $parts = explode('.', (string) $response['id_token']);
        $claims = count($parts) === 3 ? json_decode((string) base64_decode(strtr($parts[1], '-_', '+/')), true) : null;
        if (!is_array($claims)) {
            return __('No pudimos validar la respuesta de Google. Inténtalo de nuevo.');
        }
        $aud = $claims['aud'] ?? '';
        $audOk = is_array($aud) ? in_array($clientId, $aud, true) : $aud === $clientId;
        $valid = in_array($claims['iss'] ?? '', ['accounts.google.com', 'https://accounts.google.com'], true)
            && $audOk
            && (int) ($claims['exp'] ?? 0) > time() - 60
            && is_string($claims['nonce'] ?? null) && hash_equals((string) $saved['nonce'], $claims['nonce'])
            && is_string($claims['sub'] ?? null) && $claims['sub'] !== '' && strlen($claims['sub']) <= 40;
        if (!$valid) {
            log_error('Google OAuth: id_token con datos inválidos');
            return __('No pudimos validar la respuesta de Google. Inténtalo de nuevo.');
        }
        $verified = $claims['email_verified'] ?? false;
        $email = mb_strtolower(trim((string) ($claims['email'] ?? '')));
        if (!($verified === true || $verified === 'true') || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            return __('Tu cuenta de Google no tiene un correo verificado. Usa un código por correo.');
        }
        return [
            'email' => $email,
            'name' => mb_substr(trim((string) ($claims['name'] ?? '')), 0, 150),
            'sub' => $claims['sub'],
            'optin' => !empty($saved['optin']),
        ];
    }

    private static function post(string $url, array $fields): ?array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($fields),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        if ($body === false) {
            log_error('Google OAuth: error de conexión: ' . curl_error($ch));
            curl_close($ch);
            return null;
        }
        curl_close($ch);
        $data = json_decode((string) $body, true);
        return is_array($data) ? $data : null;
    }
}
