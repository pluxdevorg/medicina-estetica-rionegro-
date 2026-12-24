<?php
/**
 * Envío de correos HTML. Usa SMTP (recomendado en Hostinger) y, si no
 * está configurado, la función mail() de PHP.
 */
final class Mailer
{
    /**
     * Configuración del correo. Si el archivo .env trae SMTP_USER y SMTP_PASSWORD mandan sobre app/config.php y se
     * envía de verdad por SMTP. El remitente es MAIL_FROM o, si no está, la misma cuenta. Con Resend el usuario
     * siempre es "resend", la contraseña es la llave API y MAIL_FROM debe ser del dominio verificado.
     */
    private static function settings(): array
    {
        $cfg = config('mail', []);
        $user = Env::get('SMTP_USER');
        $pass = Env::get('SMTP_PASSWORD');
        $from = Env::get('MAIL_FROM', $user);
        if ($pass !== '' && $user !== '' && filter_var($from, FILTER_VALIDATE_EMAIL)) {
            $cfg = [
                'driver' => 'smtp', 'from_email' => $from, 'smtp_user' => $user, 'smtp_pass' => $pass,
                'smtp_host' => Env::get('SMTP_HOST', ($cfg['smtp_host'] ?? '') ?: 'smtp.hostinger.com'),
                'smtp_port' => (int) Env::get('SMTP_PORT', (string) (($cfg['smtp_port'] ?? 0) ?: 465)),
            ] + $cfg;
        }
        return $cfg;
    }

    /** ¿Hay una cuenta de correo con su contraseña? (aviso del escritorio) */
    public static function hasAccount(): bool
    {
        return !empty(self::settings()['smtp_pass']) && (self::settings()['driver'] ?? '') !== 'log';
    }

    /** ¿El sitio puede entregar correos de verdad? Con el modo "log" (pruebas) solo se guardan en un archivo. */
    public static function ready(): bool
    {
        $cfg = self::settings();
        if (($cfg['driver'] ?? '') === 'log') {
            return (bool) config('debug');
        }
        return empty($cfg['smtp_host']) || !empty($cfg['smtp_pass']);
    }

    public static function send(string $to, string $subject, string $html, ?string $replyTo = null): bool
    {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        $cfg = self::settings();
        $fromEmail = $cfg['from_email'] ?? 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $fromName = $cfg['from_name'] ?? 'Sitio web';

        $boundary = 'b' . random_token(12);
        // Versión en texto plano (para clientes de correo sin HTML y filtros anti-spam)
        $text = preg_replace(['#<(style|title)[^>]*>.*?</\1>#is', '#</td>#i', '#<br\s*/?>|</p>|</tr>|</h[1-6]>#i'], ['', ' ', "\n"], $html);
        // Conservar los enlaces: "Texto (https://...)"
        $text = preg_replace_callback('#<a\s[^>]*href="([^"]+)"[^>]*>(.*?)</a>#is', function ($m) {
            $label = trim(strip_tags($m[2]));
            $href = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
            return ($label === '' || $label === $href || str_starts_with($href, 'mailto:')) ? $label : $label . ' (' . $href . ')';
        }, $text);
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = trim(preg_replace("/\n\s*\n+/", "\n\n", implode("\n", array_map('trim', explode("\n", $text)))));

        $headers = [
            'Date: ' . date('r'),
            'From: ' . self::encodeHeader($fromName) . ' <' . $fromEmail . '>',
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
            'Message-ID: <' . random_token(8) . '@' . (parse_url((string) config('app_url'), PHP_URL_HOST) ?: 'localhost') . '>',
        ];
        // El remitente puede no tener buzón (p. ej. Resend solo envía): si alguien responde, le llega al consultorio
        $replyTo = $replyTo ?: (string) setting('email');
        if ($replyTo && $replyTo !== $fromEmail && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $headers[] = 'Reply-To: ' . $replyTo;
        }

        $body = "--$boundary\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($text)) . "\r\n"
            . "--$boundary\r\n"
            . "Content-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($html)) . "\r\n"
            . "--$boundary--\r\n";

        try {
            // Modo "log": no envía, guarda el correo en storage/logs (útil para pruebas)
            if (($cfg['driver'] ?? '') === 'log') {
                $dir = APP_PATH . '/../storage/logs';
                if (!is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
                @file_put_contents($dir . '/mail-' . date('Y-m-d') . '.log', "==== " . now() . " | Para: $to | $subject\n$text\n\n", FILE_APPEND | LOCK_EX);
                return true;
            }
            // Se entrega después de responder la página: un servidor de correo lento no frena una compra ni
            // hace que Wompi dé por perdida una notificación. Si falla queda en el registro y en el escritorio.
            after_response(static function () use ($cfg, $fromEmail, $to, $subject, $headers, $body): void {
                try {
                    $sent = !empty($cfg['smtp_host']) && !empty($cfg['smtp_pass'])
                        ? self::smtp($cfg, $fromEmail, $to, $subject, $headers, $body)
                        : @mail($to, self::encodeHeader($subject), $body, implode("\r\n", $headers), '-f' . $fromEmail);
                    $error = $sent ? '' : 'el servidor no aceptó el correo';
                } catch (Throwable $e) {
                    $error = $e->getMessage();
                }
                if ($error !== '') {
                    log_error('Error enviando correo: ' . $error, ['subject' => $subject]);
                }
                if ($error !== '' || setting('last_mail_error') !== '') {
                    save_setting('last_mail_error', $error !== '' ? now() . ' · ' . mb_substr($error, 0, 180) : '');
                }
            });
            return true;
        } catch (Throwable $e) {
            log_error('Error enviando correo: ' . $e->getMessage(), ['to' => $to, 'subject' => $subject]);
            return false;
        }
    }

    /** Correo con la plantilla visual del sitio. */
    public static function sendTemplate(string $to, string $subject, string $template, array $data = [], ?string $replyTo = null): bool
    {
        $html = render_partial('emails/layout', ['subject' => $subject, 'content' => render_partial('emails/' . $template, $data)]);
        return self::send($to, $subject, $html, $replyTo);
    }

    private static function encodeHeader(string $value): string
    {
        return preg_match('/[^\x20-\x7E]/', $value) ? '=?UTF-8?B?' . base64_encode($value) . '?=' : $value;
    }

    private static function smtp(array $cfg, string $from, string $to, string $subject, array $headers, string $body): bool
    {
        $secure = strtolower((string) ($cfg['smtp_secure'] ?? 'ssl'));
        $host = ($secure === 'ssl' ? 'ssl://' : '') . $cfg['smtp_host'];
        $socket = @stream_socket_client($host . ':' . (int) $cfg['smtp_port'], $errno, $errstr, 15);
        if (!$socket) {
            throw new RuntimeException("No se pudo conectar al servidor SMTP: $errstr ($errno)");
        }
        stream_set_timeout($socket, 15);

        $read = function () use ($socket): string {
            $data = '';
            while (($line = fgets($socket, 515)) !== false) {
                $data .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $data;
        };
        // $secret: el comando es el usuario o la contraseña; nunca se escribe en el error (va al registro y al panel)
        $cmd = function (string $command, array $expect, bool $secret = false) use ($socket, $read): string {
            fwrite($socket, $command . "\r\n");
            $response = $read();
            if (!in_array((int) substr($response, 0, 3), $expect, true)) {
                throw new RuntimeException($secret
                    ? 'El servidor de correo no aceptó el usuario o la contraseña (' . (int) substr($response, 0, 3) . ').'
                    : 'SMTP: respuesta inesperada a "' . strtok($command, ' ') . '": ' . trim($response));
            }
            return $response;
        };

        $read();
        $ehloHost = parse_url((string) config('app_url'), PHP_URL_HOST) ?: 'localhost';
        $cmd('EHLO ' . $ehloHost, [250]);
        if ($secure === 'tls') {
            $cmd('STARTTLS', [220]);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('SMTP: no se pudo iniciar TLS');
            }
            $cmd('EHLO ' . $ehloHost, [250]);
        }
        $cmd('AUTH LOGIN', [334]);
        $cmd(base64_encode((string) $cfg['smtp_user']), [334], true);
        $cmd(base64_encode((string) $cfg['smtp_pass']), [235], true);
        $cmd('MAIL FROM:<' . $from . '>', [250]);
        $cmd('RCPT TO:<' . $to . '>', [250, 251]);
        $cmd('DATA', [354]);

        $message = implode("\r\n", array_merge($headers, ['To: <' . $to . '>', 'Subject: ' . self::encodeHeader($subject)])) . "\r\n\r\n" . $body;
        // "Dot-stuffing": las líneas que empiezan por punto se duplican
        $message = preg_replace('/^\./m', '..', $message);
        $cmd($message . "\r\n.", [250]);
        $cmd('QUIT', [221]);
        fclose($socket);
        return true;
    }
}
