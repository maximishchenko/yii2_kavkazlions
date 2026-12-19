<?php

declare(strict_types=1);

namespace frontend\tests\unit\components;

use frontend\components\ImageHtml;
use PHPUnit\Framework\TestCase;
use Yii;

final class ImageHtmlTest extends TestCase
{
    private array $aliases;
    private string $directory;

    protected function setUp(): void
    {
        $this->aliases = Yii::$aliases;
        $this->directory = Yii::getAlias('@frontend/runtime') . '/image-html-' . uniqid();
        mkdir($this->directory);
        file_put_contents($this->directory . '/image.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='
        ));
        Yii::setAlias('@frontend/web', $this->directory);
    }

    protected function tearDown(): void
    {
        Yii::$aliases = $this->aliases;
        unlink($this->directory . '/image.png');
        rmdir($this->directory);
    }

    public function testLocalDimensionsAndExplicitLoading(): void
    {
        $options = ImageHtml::imageOptions('/image.png?v=2', ['loading' => 'eager', 'fetchpriority' => 'high']);
        self::assertSame(1, $options['width']);
        self::assertSame(1, $options['height']);
        self::assertSame('eager', $options['loading']);
        self::assertSame('high', $options['fetchpriority']);
        self::assertSame(120, ImageHtml::imageOptions('/image.png', ['width' => 120])['height']);
        self::assertSame(40, ImageHtml::imageOptions('/image.png', ['width' => 120, 'height' => 40])['height']);
    }

    public function testUnavailableAndNonLocalSourcesAreLeftWithoutDimensions(): void
    {
        foreach (['/missing.jpg', 'https://example.test/image.png', '//example.test/image.png', '/%2e%2e/image.png', 'data:image/png;base64,abc'] as $src) {
            self::assertSame(['loading' => 'lazy', 'decoding' => 'async'], ImageHtml::imageOptions($src));
        }
    }

    public function testEditorMarkupPreservesTextLinksAndImageAttributes(): void
    {
        $html = '<p>Текст <a href="/original.png">фото</a></p>'
            . '<img src="/image.png" alt="Лагерь &amp; спорт" data-caption="1 > 0">';
        $optimized = ImageHtml::optimizeImages($html);
        self::assertStringStartsWith('<p>Текст <a href="/original.png">фото</a></p>', $optimized);
        self::assertStringContainsString('alt="Лагерь &amp; спорт"', $optimized);
        self::assertStringContainsString('width="1"', $optimized);
        self::assertStringContainsString('height="1"', $optimized);
        self::assertStringContainsString('loading="lazy"', $optimized);
        self::assertSame($optimized, ImageHtml::optimizeImages($optimized));
        self::assertSame('<p>Без фото</p>', ImageHtml::optimizeImages('<p>Без фото</p>'));
    }

    public function testModelNameAndUpdatedAtReachImageMarkup(): void
    {
        $model = (object) ['name' => 'Лагерь "Львы"', 'updated_at' => 1790000001];
        $html = ImageHtml::img('/image.png', ['model' => $model, 'alt' => 'Old']);
        self::assertStringContainsString('alt="Лагерь &quot;Львы&quot;"', $html);
        self::assertStringContainsString('src="/image.png?v=1790000001"', $html);
        self::assertStringNotContainsString('model=', $html);
        $model->updated_at++;
        self::assertStringContainsString('v=1790000002', ImageHtml::img('/image.png', ['model' => $model]));
    }

    public function testVersionsPreserveQueryAndFragmentAndReplaceExistingVersion(): void
    {
        self::assertSame('/image.png?size=small&v=42#photo', ImageHtml::versionUrl('/image.png?size=small&v=1#photo', 42));
        self::assertSame('/missing.png?v=42', ImageHtml::versionUrl('/missing.png', 42));
        self::assertSame('/image.png?v=12', ImageHtml::versionUrl('/image.png?v=12'));
        self::assertSame('/image.png?v=' . filemtime($this->directory . '/image.png'), ImageHtml::versionUrl('/image.png'));
        self::assertNull(ImageHtml::versionUrl(null, 42));
        foreach (['https://example.test/image.png?x=1#photo', '//example.test/image.png', 'data:image/png;base64,abc'] as $url) {
            self::assertSame($url, ImageHtml::versionUrl($url, 42));
        }
    }

    public function testEditorImagesAndPictureSourcesUseOwnerMetadata(): void
    {
        $model = (object) ['name' => 'Название записи', 'updated_at' => 42];
        $html = '<picture><source srcset="/small.webp 1x,/large.webp 2x" type="image/webp">'
            . '<img src="/image.png?v=1" alt="Old"></picture>';
        $optimized = ImageHtml::optimizeImages($html, $model);
        self::assertStringContainsString('alt="Название записи"', $optimized);
        self::assertStringContainsString('src="/image.png?v=42"', $optimized);
        self::assertStringContainsString('srcset="/small.webp?v=42 1x,/large.webp?v=42 2x"', $optimized);
        self::assertStringNotContainsString('<source alt=', $optimized);
        self::assertSame($optimized, ImageHtml::optimizeImages($optimized, $model));
    }
}
