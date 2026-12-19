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
        $model = $options['model'] ?? null;
        unset($options['model']);
        if ($model !== null) {
            $options['alt'] = (string) ($model->name ?? $options['alt'] ?? '');
        }
        $src = self::versionUrl($src, $model->updated_at ?? null);
        return parent::img($src, self::imageOptions($src, $options));
    }

    /** Keep existing query parameters/fragments; never modify third-party URLs. */
    public static function versionUrl($url, $updatedAt = null)
    {
        if (!is_string($url) || $url === '') {
            return $url;
        }
        $parts = parse_url($url);
        if ($parts === false || !self::isLocalUrl($parts)) {
            return $url;
        }
        $version = (int) $updatedAt;
        if ($version <= 0) {
            if (preg_match('/(?:^|&)v=[^&]+/', $parts['query'] ?? '')) {
                return $url;
            }
            $path = self::localPath($parts);
            $version = $path ? (int) filemtime($path) : 0;
        }
        if ($version <= 0) {
            return $url;
        }
        $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';
        $base = explode('?', explode('#', $url, 2)[0], 2)[0];
        $query = preg_replace('/(?:^|&)v=[^&]*/', '', $parts['query'] ?? '');
        $query = trim($query, '&');
        return $base . '?' . ($query !== '' ? $query . '&' : '') . 'v=' . $version . $fragment;
    }

    private static function isLocalUrl(array $parts): bool
    {
        if (!isset($parts['host']) && !isset($parts['scheme'])) {
            return true;
        }
        return isset($parts['host'])
            && in_array($parts['scheme'] ?? 'https', ['http', 'https'], true)
            && Yii::$app instanceof \yii\web\Application
            && strcasecmp($parts['host'], Yii::$app->request->hostName) === 0;
    }

    private static function localPath(array $parts): ?string
    {
        $root = realpath(Yii::getAlias('@frontend/web'));
        $path = $root ? realpath($root . '/' . ltrim(rawurldecode($parts['path'] ?? ''), '/')) : false;
        return $path && str_starts_with($path, $root . DIRECTORY_SEPARATOR) && is_file($path) ? $path : null;
    }

    public static function imageOptions($src, array $options = []): array
    {
        $options += ['loading' => 'lazy', 'decoding' => 'async'];
        if (isset($options['width'], $options['height']) || !is_string($src)) {
            return $options;
        }

        // Never fetch remote URLs or inspect files outside the public directory.
        $url = parse_url($src);
        if ($url === false || !self::isLocalUrl($url)) {
            return $options;
        }
        $path = self::localPath($url);
        if (!$path) {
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
    public static function optimizeImages(string $html, ?object $model = null): string
    {
        $library = [];
        // Resolve editor-selected library images in one query, never per <img>.
        if (Yii::$app !== null && Yii::$app->has('db')
            && preg_match_all('~/uploads/materials-images/([^\s"\x27?&#<>,]+)~', $html, $files)) {
            foreach (\frontend\models\MaterialsImages::find()->where([
                'image' => array_unique(array_map('rawurldecode', $files[1])),
            ])->all() as $image) {
                $library[$image->image] = $image;
            }
        }
        $imageModel = static function (string $url) use ($library, $model): ?object {
            $parts = parse_url($url);
            if ($parts !== false && self::isLocalUrl($parts)
                && str_starts_with($parts['path'] ?? '', '/uploads/materials-images/')) {
                return $library[rawurldecode(basename($parts['path']))] ?? $model;
            }
            return $model;
        };
        return preg_replace_callback('/<(?:img|source)\b(?:[^>"\x27]|"[^"]*"|\x27[^\x27]*\x27)*>/i', static function (array $match) use ($imageModel): string {
            $document = new \DOMDocument();
            @$document->loadHTML('<?xml encoding="UTF-8">' . $match[0], LIBXML_NONET | LIBXML_HTML_NODEFDTD);
            $image = $document->getElementsByTagName('img')->item(0)
                ?? $document->getElementsByTagName('source')->item(0);
            if (!$image) {
                return $match[0];
            }
            $options = [];
            foreach ($image->attributes as $attribute) {
                $options[$attribute->name] = $attribute->value;
            }
            $model = $imageModel($options['src'] ?? '');
            if ($image->tagName === 'img') {
                $options = self::imageOptions($image->getAttribute('src'), $options);
                $options['alt'] = (string) ($model->name ?? $options['alt'] ?? '');
            }
            if (isset($options['src'])) {
                $options['src'] = self::versionUrl($options['src'], $model->updated_at ?? null);
            }
            if (isset($options['srcset']) && !str_contains($options['srcset'], 'data:')) {
                $options['srcset'] = preg_replace_callback('/(^|,\s*)([^\s,]+)(\s+[^,]+)?/', static function (array $source) use ($imageModel): string {
                    return $source[1] . self::versionUrl($source[2], $imageModel($source[2])->updated_at ?? null) . ($source[3] ?? '');
                }, $options['srcset']);
            }
            foreach ($options as $name => $value) {
                $image->setAttribute($name, (string) $value);
            }
            $markup = $document->saveHTML($image);
            // libxml's HTML4 serializer does not recognize HTML5's void <source>.
            return $image->tagName === 'source' ? str_replace('</source>', '', $markup) : $markup;
        }, $html);
    }
}
