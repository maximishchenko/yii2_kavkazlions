<?php

declare(strict_types=1);

namespace frontend\components;

use Yii;
use yii\helpers\Html;

/** Image defaults shared by frontend templates. */
final class ImageHtml extends Html
{
    private static array $dimensions = [];

    public static function img($src, $options = [])
    {
        return parent::img($src, self::imageOptions($src, $options));
    }

    public static function imageOptions($src, array $options = []): array
    {
        $options += ['loading' => 'lazy', 'decoding' => 'async'];
        if (isset($options['width'], $options['height']) || !is_string($src)) {
            return $options;
        }

        // Never fetch remote URLs or inspect files outside the public directory.
        $url = parse_url($src);
        if ($url === false || isset($url['host']) || isset($url['scheme'])) {
            return $options;
        }
        $root = realpath(Yii::getAlias('@frontend/web'));
        $path = $root ? realpath($root . '/' . ltrim(rawurldecode($url['path'] ?? ''), '/')) : false;
        if (!$path || !str_starts_with($path, $root . DIRECTORY_SEPARATOR) || !is_file($path)) {
            return $options;
        }
        $size = self::$dimensions[$path] ??= (@getimagesize($path) ?: []);
        // Preserve explicitly supplied dimensions; derive only a missing side.
        if ($size && $size[0] > 0 && $size[1] > 0) {
            if (isset($options['width'])) {
                $options['height'] = (int) round((float) $options['width'] * $size[1] / $size[0]);
            } elseif (isset($options['height'])) {
                $options['width'] = (int) round((float) $options['height'] * $size[0] / $size[1]);
            } else {
                $options += ['width' => $size[0], 'height' => $size[1]];
            }
        }
        return $options;
    }

    /** Enrich editor-generated images without rewriting surrounding markup. */
    public static function optimizeImages(string $html): string
    {
        return preg_replace_callback('/<img\b(?:[^>"\x27]|"[^"]*"|\x27[^\x27]*\x27)*>/i', static function (array $match): string {
            $document = new \DOMDocument();
            @$document->loadHTML('<?xml encoding="UTF-8">' . $match[0], LIBXML_NONET | LIBXML_HTML_NODEFDTD);
            $image = $document->getElementsByTagName('img')->item(0);
            if (!$image || !$image->hasAttribute('src')) {
                return $match[0];
            }
            $options = [];
            foreach ($image->attributes as $attribute) {
                $options[$attribute->name] = $attribute->value;
            }
            foreach (self::imageOptions($image->getAttribute('src'), $options) as $name => $value) {
                $image->setAttribute($name, (string) $value);
            }
            return $document->saveHTML($image);
        }, $html);
    }
}
