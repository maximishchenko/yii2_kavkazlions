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
}
