<?php

declare(strict_types=1);

namespace common\services;

final class WebpImageConverter
{
    public const QUALITY = 80;
    public const MAX_DIMENSION = 1920;

    /**
     * Конвертирует изображение jpeg/png/webp в формат webp с оптимизацией размера.
     * Если файл уже имеет формат webp, он оптимизируется по тому же пути.
     */
    public function convert(string $sourcePath, int $quality = self::QUALITY, int $maxDimension = self::MAX_DIMENSION): ?string
    {
        if (!file_exists($sourcePath) || !function_exists('imagewebp')) {
            return null;
        }

        $mimeType = mime_content_type($sourcePath);

        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($sourcePath);
                if ($image !== false) {
                    imagepalettetotruecolor($image);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                }
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($sourcePath);
                break;
            default:
                return null;
        }

        if ($image === false) {
            return null;
        }

        $webpPath = $mimeType === 'image/webp' ? $sourcePath : self::getWebpPath($sourcePath);
        if ($webpPath === null) {
            imagedestroy($image);
            return null;
        }

        $resizedImage = $this->resizeIfNeeded($image, $maxDimension);
        if ($resizedImage !== null) {
            imagedestroy($image);
            $image = $resizedImage;
        }

        $result = imagewebp($image, $webpPath, $quality);
        imagedestroy($image);

        return $result ? $webpPath : null;
    }

    public static function getWebpPath(string $file): ?string
    {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (!in_array($extension, ['png', 'jpg', 'jpeg'], true)) {
            return null;
        }

        return substr($file, 0, -strlen($extension)) . 'webp';
    }

    private function resizeIfNeeded(\GdImage $image, int $maxDimension): ?\GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $maxSide = max($width, $height);

        if ($maxSide <= $maxDimension) {
            return null;
        }

        $ratio = $maxDimension / $maxSide;
        $newWidth = (int) round($width * $ratio);
        $newHeight = (int) round($height * $ratio);

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        if ($resized === false) {
            return null;
        }

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        if ($transparent !== false) {
            imagefill($resized, 0, 0, $transparent);
        }
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $resized;
    }
}
