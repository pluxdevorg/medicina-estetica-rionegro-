<?php
/**
 * Reseñas de Google del consultorio (Google Places API "New").
 *
 * Reglas de Google que determinan cómo funciona:
 * - Google entrega como máximo 5 reseñas, las que considera más relevantes,
 *   más la calificación promedio y el número total de reseñas.
 * - Las condiciones de uso NO permiten guardar las reseñas (solo el Place ID),
 *   así que se consultan cada vez que un visitante llega a la sección y nunca
 *   se almacenan.
 * - Google regala 1.000 consultas de reseñas al mes. Para no generar cobros hay
 *   un tope mensual (Ajustes → Reseñas de Google); al alcanzarlo, la sección
 *   muestra los testimonios del panel hasta el mes siguiente.
 */
final class GoogleReviews
{
    private const ENDPOINT = 'https://places.googleapis.com/v1/places/';
    private const FIELDS = 'displayName,rating,userRatingCount,googleMapsUri,googleMapsLinks,reviews';

    /** Hay llave de API y Place ID guardados. */
    public static function configured(): bool
    {
        return trim((string) setting('google_places_api_key')) !== '' && self::placeId() !== '';
    }

    /** Las reseñas de Google deben mostrarse en la web. */
    public static function enabled(): bool
    {
        return setting('google_reviews_enabled', '0') === '1' && self::configured();
    }

    public static function placeId(): string
    {
        return preg_replace('/[^A-Za-z0-9_-]/', '', (string) setting('google_place_id'));
    }

    /** Consultas hechas a Google este mes (solo se guarda el número, nunca contenido de Google). */
    public static function usage(): int
    {
        $data = json_decode((string) setting('google_reviews_usage'), true);
        return is_array($data) && ($data['month'] ?? '') === date('Y-m') ? (int) ($data['count'] ?? 0) : 0;
    }

    public static function monthlyLimit(): int
    {
        return max(0, (int) setting('google_reviews_monthly_limit', 900));
    }

    /**
     * Reseñas listas para mostrar en la web, o null si no hay disponibles
     * (desactivadas, tope mensual alcanzado o Google no respondió).
     */
    public static function forWebsite(string $lang): ?array
    {
        if (!self::enabled() || self::usage() >= self::monthlyLimit()) {
            return null;
        }
        try {
            $data = self::load($lang);
        } catch (RuntimeException $e) {
            log_error('Reseñas de Google: ' . $e->getMessage());
            return null;
        }
        return $data['reviews'] ? $data : null;
    }

    /**
     * Consulta Google. Lanza RuntimeException con el motivo si algo falla
     * (lo usa también el botón "Probar conexión" del panel).
     *
     * @return array{name: string, rating: float, total: int, reviewsUrl: string, writeUrl: string, reviews: list<array>}
     */
    public static function load(string $lang = 'es'): array
    {
        if (!self::configured()) {
            throw new RuntimeException('Falta la llave de API o el Place ID.');
        }
        self::countRequest();

        // 'google_places_endpoint' en config.php solo se usa para pruebas locales
        $url = rtrim((string) config('google_places_endpoint', self::ENDPOINT), '/') . '/'
            . rawurlencode(self::placeId()) . '?languageCode=' . ($lang === 'en' ? 'en' : 'es');
        [$code, $body] = self::httpGet($url, [
            'X-Goog-Api-Key: ' . trim((string) setting('google_places_api_key')),
            'X-Goog-FieldMask: ' . self::FIELDS,
        ]);
        $place = json_decode((string) $body, true);
        if ($code !== 200 || !is_array($place)) {
            $message = is_array($place) ? (string) ($place['error']['message'] ?? '') : '';
            throw new RuntimeException($message !== '' ? $message : 'Google no respondió (código ' . $code . ').');
        }

        $reviews = [];
        foreach ($place['reviews'] ?? [] as $r) {
            $text = trim((string) ($r['text']['text'] ?? $r['originalText']['text'] ?? ''));
            if ($text === '') {
                continue; // Calificaciones sin comentario: no hay nada que mostrar en la tarjeta
            }
            $reviews[] = [
                'author'    => (string) ($r['authorAttribution']['displayName'] ?? ''),
                'authorUrl' => self::safeUrl($r['authorAttribution']['uri'] ?? ''),
                'photo'     => self::safeUrl($r['authorAttribution']['photoUri'] ?? ''),
                'rating'    => max(0, min(5, (int) round((float) ($r['rating'] ?? 0)))),
                'time'      => (string) ($r['relativePublishTimeDescription'] ?? ''),
                'text'      => $text,
                'url'       => self::safeUrl($r['googleMapsUri'] ?? ''),
            ];
        }

        return [
            'name'       => (string) ($place['displayName']['text'] ?? ''),
            'rating'     => round((float) ($place['rating'] ?? 0), 1),
            'total'      => (int) ($place['userRatingCount'] ?? 0),
            'reviewsUrl' => self::safeUrl($place['googleMapsLinks']['reviewsUri'] ?? $place['googleMapsUri'] ?? ''),
            'writeUrl'   => self::safeUrl($place['googleMapsLinks']['writeAReviewUri'] ?? ''),
            'reviews'    => $reviews,
        ];
    }

    private static function countRequest(): void
    {
        save_setting('google_reviews_usage', json_encode(['month' => date('Y-m'), 'count' => self::usage() + 1]));
        setting('__reset');
    }

    /** Solo enlaces https (vienen de Google, pero se validan antes de imprimirlos). */
    private static function safeUrl(mixed $url): string
    {
        $url = (string) $url;
        return preg_match('#^https://#i', $url) ? $url : '';
    }

    /** @return array{0: int, 1: string|false} código HTTP y cuerpo (también en errores, para leer el mensaje de Google) */
    private static function httpGet(string $url, array $headers): array
    {
        $headers[] = 'Accept: application/json';
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_HTTPHEADER => $headers,
            ]);
            $body = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return [$code, $body];
        }
        $ctx = stream_context_create(['http' => [
            'timeout' => 10,
            'header' => implode("\r\n", $headers) . "\r\n",
            'ignore_errors' => true,
        ]]);
        $body = @file_get_contents($url, false, $ctx);
        $responseHeaders = function_exists('http_get_last_response_headers') ? (http_get_last_response_headers() ?? []) : ($http_response_header ?? []);
        $code = preg_match('#^HTTP/\S+\s+(\d{3})#', $responseHeaders[0] ?? '', $m) ? (int) $m[1] : 0;
        return [$code, $body];
    }
}
