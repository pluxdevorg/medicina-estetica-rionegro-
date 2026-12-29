<?php
/**
 * Subida segura de imágenes a /uploads/AAAA/MM/.
 * Valida el contenido real del archivo (no solo la extensión) y
 * reduce las imágenes muy grandes para que la web cargue rápido.
 */
final class Upload
{
    private const MAX_BYTES = 8 * 1024 * 1024;
    private const MAX_WIDTH = 1600;
    private const MAX_PIXELS = 40_000_000; // Una imagen de pocos KB puede ocupar gigas al abrirla
    private const TYPES = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp',
        IMAGETYPE_GIF  => 'gif',
    ];

    /**
     * @param array $file Elemento de $_FILES
     * @param int $maxWidth Las más anchas se reducen a este ancho
     * @return string Ruta relativa dentro de /uploads (ej: "2026/10/crema-facial-a1b2c3.jpg")
     */
    public static function image(array $file, int $maxWidth = self::MAX_WIDTH): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::errorMessage((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE)));
        }
        if ($file['size'] > self::MAX_BYTES) {
            throw new RuntimeException('La imagen supera el tamaño máximo de 8 MB.');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Archivo no válido.');
        }
        $info = @getimagesize($file['tmp_name']);
        if (!$info || !isset(self::TYPES[$info[2]])) {
            throw new RuntimeException('Solo se permiten imágenes JPG, PNG, WEBP o GIF.');
        }
        if ($info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > self::MAX_PIXELS) {
            throw new RuntimeException('La imagen es demasiado grande (máximo 40 megapíxeles). Redúcela antes de subirla.');
        }
        $ext = self::TYPES[$info[2]];
        $base = slugify(pathinfo((string) $file['name'], PATHINFO_FILENAME));
        $relDir = date('Y') . '/' . date('m');
        $absDir = PUBLIC_PATH . '/uploads/' . $relDir;
        if (!is_dir($absDir) && !mkdir($absDir, 0755, true)) {
            throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
        }
        $name = mb_substr($base, 0, 60) . '-' . substr(random_token(4), 0, 6) . '.' . $ext;
        $dest = $absDir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('No se pudo guardar la imagen.');
        }
        @chmod($dest, 0644);
        self::resize($dest, $info[2], (int) $info[0], (int) $info[1], $maxWidth);
        return $relDir . '/' . $name;
    }

    public static function hasFile(string $field): bool
    {
        return isset($_FILES[$field]) && ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /** Reorganiza $_FILES['campo'] múltiple en una lista de archivos. */
    public static function multiple(string $field): array
    {
        if (empty($_FILES[$field]['name']) || !is_array($_FILES[$field]['name'])) {
            return [];
        }
        $files = [];
        foreach ($_FILES[$field]['name'] as $i => $name) {
            if ($_FILES[$field]['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $files[] = [
                'name' => $name,
                'type' => $_FILES[$field]['type'][$i],
                'tmp_name' => $_FILES[$field]['tmp_name'][$i],
                'error' => $_FILES[$field]['error'][$i],
                'size' => $_FILES[$field]['size'][$i],
            ];
        }
        return $files;
    }

    /** Borra un archivo subido (solo dentro de /uploads, y no las imágenes originales del sitio). */
    public static function delete(?string $relPath): void
    {
        if (!$relPath || preg_match('#^https?://#', $relPath) || str_contains($relPath, '..')) {
            return;
        }
        $path = PUBLIC_PATH . '/uploads/' . ltrim($relPath, '/');
        // Las imágenes heredadas de WordPress (2019-2025, elementor/) no se eliminan.
        if (!preg_match('#^20(2[6-9]|[3-9]\d)/#', ltrim($relPath, '/'))) {
            return;
        }
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private static function resize(string $path, int $type, int $width, int $height, int $maxWidth): void
    {
        if ($width <= $maxWidth || !function_exists('imagecreatetruecolor') || $type === IMAGETYPE_GIF) {
            return;
        }
        $src = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default        => false,
        };
        if (!$src) {
            return;
        }
        $newH = (int) round($height * $maxWidth / $width);
        $dst = imagecreatetruecolor($maxWidth, $newH);
        if ($type !== IMAGETYPE_JPEG) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $newH, $width, $height);
        match ($type) {
            IMAGETYPE_JPEG => imagejpeg($dst, $path, 82),
            IMAGETYPE_PNG  => imagepng($dst, $path, 7),
            IMAGETYPE_WEBP => imagewebp($dst, $path, 82),
            default        => null,
        };
        imagedestroy($src);
        imagedestroy($dst);
    }

    private static function errorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La imagen es demasiado pesada.',
            UPLOAD_ERR_PARTIAL => 'La imagen se subió de forma incompleta. Intenta de nuevo.',
            UPLOAD_ERR_NO_FILE => 'No seleccionaste ninguna imagen.',
            default => 'No se pudo subir la imagen (código ' . $code . ').',
        };
    }
}
