<?php
/**
 * Página "Nuestra clínica" (/nuestra-clinica/): texto y fotos del consultorio.
 * Se edita en el panel → Sitio web → Nuestra clínica. Todo vive en el ajuste 'clinic':
 * {"active": true, "text": "…", "text_en": "…", "photos": [{"path": "2027/01/sala-a1b2c3.jpg", "caption": "…", "caption_en": "…"}]}
 */
final class Clinic
{
    public const PATH = '/nuestra-clinica/';
    public const MAX_PHOTOS = 40;
    public const TEXT = 'Contamos con un amplio espacio creado para el bienestar y confort de nuestros pacientes, equipado siempre con la más alta calidad.';

    /** Datos guardados, completos y con la forma correcta. */
    public static function data(?string $json = null): array
    {
        $saved = json_decode($json ?? (string) setting('clinic', ''), true);
        $saved = is_array($saved) ? $saved : [];
        $photos = [];
        foreach ((array) ($saved['photos'] ?? []) as $p) {
            if (is_array($p) && is_string($p['path'] ?? null) && $p['path'] !== '') {
                $photos[] = ['path' => $p['path'], 'caption' => (string) ($p['caption'] ?? ''), 'caption_en' => (string) ($p['caption_en'] ?? '')];
            }
        }
        return [
            'active' => !empty($saved['active']),
            'text' => (string) ($saved['text'] ?? self::TEXT),
            'text_en' => (string) ($saved['text_en'] ?? ''),
            'photos' => $photos,
        ];
    }

    /** ¿La ve el público? Publicada y con al menos una foto. */
    public static function visible(): bool
    {
        $d = self::data();
        return $d['active'] && $d['photos'] !== [];
    }

    /** Texto o descripción en el idioma actual. Sin versión en inglés se usa la traducción conocida o el español. */
    public static function text(array $row, string $key): string
    {
        return is_en() && $row[$key . '_en'] !== '' ? $row[$key . '_en'] : __($row[$key]);
    }

    /** Agrega una foto al final. Devuelve su ruta dentro de /uploads. */
    public static function addPhoto(array $file): string
    {
        $path = Upload::image($file, 2000);
        try {
            self::update(function (array $d) use ($path) {
                if (count($d['photos']) >= self::MAX_PHOTOS) {
                    throw new RuntimeException('Ya hay ' . self::MAX_PHOTOS . ' fotos, que es el máximo. Quita alguna para subir otra.');
                }
                $d['photos'][] = ['path' => $path, 'caption' => '', 'caption_en' => ''];
                return $d;
            });
        } catch (Throwable $e) {
            Upload::delete($path);
            throw $e;
        }
        return $path;
    }

    /**
     * Guarda el formulario. $captions: ruta => [descripción, en inglés], en el orden elegido; $removed: rutas quitadas.
     * Las fotos que no venían en el formulario (subidas desde otra ventana) se conservan al final.
     */
    public static function save(bool $active, string $text, string $textEn, array $captions, array $removed): array
    {
        $gone = [];
        $saved = self::update(function (array $d) use ($active, $text, $textEn, $captions, $removed, &$gone) {
            $current = array_column($d['photos'], null, 'path');
            $gone = array_values(array_intersect(array_keys($current), $removed));
            $current = array_diff_key($current, array_flip($gone));
            $photos = [];
            foreach ($captions as $path => [$caption, $captionEn]) {
                if (isset($current[$path])) {
                    $photos[] = ['path' => $path, 'caption' => $caption, 'caption_en' => $captionEn];
                    unset($current[$path]);
                }
            }
            $photos = array_merge($photos, array_values($current));
            return ['active' => $active && $photos !== [], 'text' => $text, 'text_en' => $textEn, 'photos' => $photos];
        });
        foreach ($gone as $path) {
            Upload::delete($path);
        }
        return $saved;
    }

    /** Relee dentro de la transacción: se pueden estar subiendo varias fotos a la vez. */
    private static function update(callable $change): array
    {
        return db()->transaction(function () use ($change) {
            $row = db()->fetchColumn("SELECT setting_value FROM settings WHERE setting_key = 'clinic'" . (db()->driver() === 'mysql' ? ' FOR UPDATE' : ''));
            $data = $change(self::data((string) $row));
            save_setting('clinic', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            return $data;
        });
    }
}
