<?php

declare(strict_types=1);

namespace backend\tests\unit\traits;

use backend\traits\FileTrait;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

final class FileTraitTest extends TestCase
{
    private string $uploadPath = 'uploads/test-file-trait/';
    private string $testDir;
    private string $previousCwd;
    private ?\yii\base\Application $previousApp;
    /** @var string[] */
    private array $tempFiles = [];

    protected function setUp(): void
    {
        $this->previousApp = Yii::$app;
        $projectRoot = str_replace('\\', '/', dirname(__DIR__, 4));
        if (Yii::$app === null) {
            new \yii\console\Application([
                'id' => 'file-trait-test',
                'basePath' => $projectRoot . '/backend',
                'params' => require $projectRoot . '/common/config/params.php',
            ]);
        }
        $this->previousCwd = (string) getcwd();
        chdir($projectRoot . '/backend/web');
        $this->testDir = $projectRoot . '/frontend/web/' . $this->uploadPath;
        if (!is_dir($this->testDir)) {
            mkdir($this->testDir, 0775, true);
        }
    }

    protected function tearDown(): void
    {
        Yii::$app = $this->previousApp;
        chdir($this->previousCwd);
        foreach (array_merge(glob($this->testDir . '*') ?: [], $this->tempFiles) as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        if (is_dir($this->testDir)) {
            rmdir($this->testDir);
        }
    }

    public function testLargeJpegIsResizedConvertedAndSourceRemoved(): void
    {
        $source = $this->createTempFile('jpg');
        $image = imagecreatetruecolor(2400, 1600);
        imagefill($image, 0, 0, (int) imagecolorallocate($image, 180, 60, 40));
        imagejpeg($image, $source, 95);
        imagedestroy($image);
        $sourceSize = filesize($source);

        $model = $this->createModel('photo.jpg', $source, 'image/jpeg');
        $model->uploadFile('imageFile', 'image', $this->uploadPath);

        self::assertStringEndsWith('.webp', $model->image);
        $storedPath = $this->testDir . $model->image;
        self::assertFileExists($storedPath);
        self::assertCount(1, glob($this->testDir . '*'));

        $size = getimagesize($storedPath);
        self::assertSame('image/webp', $size['mime']);
        self::assertSame([1920, 1280], [$size[0], $size[1]]);
        self::assertLessThan($sourceSize * 0.5, filesize($storedPath));
    }

    public function testPngKeepsTransparencyAndOriginalIsRemoved(): void
    {
        $source = $this->createTempFile('png');
        $image = imagecreatetruecolor(400, 300);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
        imagefill($image, 0, 0, $transparent);
        imagefilledrectangle($image, 100, 100, 300, 200, (int) imagecolorallocatealpha($image, 200, 30, 30, 0));
        imagepng($image, $source);
        imagedestroy($image);

        $model = $this->createModel('logo.png', $source, 'image/png');
        $model->uploadFile('imageFile', 'image', $this->uploadPath);

        self::assertStringEndsWith('.webp', $model->image);
        self::assertCount(1, glob($this->testDir . '*'));

        $webp = imagecreatefromwebp($this->testDir . $model->image);
        $corner = imagecolorat($webp, 10, 10);
        $cornerAlpha = ($corner & 0x7F000000) >> 24;
        $center = imagecolorat($webp, 200, 150);
        $centerAlpha = ($center & 0x7F000000) >> 24;
        imagedestroy($webp);

        self::assertGreaterThanOrEqual(120, $cornerAlpha);
        self::assertLessThanOrEqual(5, $centerAlpha);
    }

    public function testExistingWebpIsOptimizedInPlaceAndKeptInDb(): void
    {
        $source = $this->createTempFile('webp');
        $image = imagecreatetruecolor(800, 600);
        for ($y = 0; $y < 600; $y += 4) {
            for ($x = 0; $x < 800; $x += 4) {
                $color = imagecolorallocate($image, ($x * 7) % 255, ($y * 5) % 255, ($x + $y) % 255);
                imagefilledrectangle($image, $x, $y, $x + 3, $y + 3, (int) $color);
            }
        }
        imagewebp($image, $source, 100);
        imagedestroy($image);
        $losslessSize = filesize($source);

        $model = $this->createModel('already.webp', $source, 'image/webp');
        $model->uploadFile('imageFile', 'image', $this->uploadPath);

        self::assertStringEndsWith('.webp', $model->image);
        $storedPath = $this->testDir . $model->image;
        self::assertFileExists($storedPath);
        self::assertCount(1, glob($this->testDir . '*'));

        $size = getimagesize($storedPath);
        self::assertSame([800, 600], [$size[0], $size[1]]);
        self::assertLessThan($losslessSize, filesize($storedPath));
    }

    public function testVideoIsSavedAsOriginalForDeferredConversion(): void
    {
        $source = $this->createTempFile('mp4');
        $this->generateVideo($source);

        $model = $this->createModel('clip.mp4', $source, 'video/mp4');
        $model->uploadFile('imageFile', 'image', $this->uploadPath);

        self::assertStringEndsWith('.mp4', $model->image);
        $storedPath = $this->testDir . $model->image;
        self::assertFileExists($storedPath);
        self::assertCount(1, glob($this->testDir . '*'));
        self::assertSame('video/mp4', mime_content_type($storedPath));
    }

    public function testDocumentFileIsSavedWithoutVideoConversion(): void
    {
        $source = $this->createTempFile('pdf');
        file_put_contents($source, '%PDF-1.4 fake document');

        $model = $this->createModel('doc.pdf', $source, 'application/pdf');
        $model->uploadFile('imageFile', 'image', $this->uploadPath);

        self::assertStringEndsWith('.pdf', $model->image);
        self::assertFileExists($this->testDir . $model->image);
    }

    public function testReplacingImageRemovesPreviousWebpFile(): void
    {
        $firstSource = $this->createTempFile('jpg');
        $image = imagecreatetruecolor(600, 400);
        imagejpeg($image, $firstSource);
        imagedestroy($image);

        $model = $this->createModel('first.jpg', $firstSource, 'image/jpeg');
        $model->uploadFile('imageFile', 'image', $this->uploadPath);
        $oldFile = $this->testDir . $model->image;

        $secondSource = $this->createTempFile('jpg');
        $image = imagecreatetruecolor(600, 400);
        imagejpeg($image, $secondSource);
        imagedestroy($image);

        $model->isNewRecord = false;
        $model->imageFile = $this->createUpload('second.jpg', $secondSource, 'image/jpeg');
        $model->uploadFile('imageFile', 'image', $this->uploadPath);

        self::assertFileDoesNotExist($oldFile);
        self::assertFileExists($this->testDir . $model->image);
        self::assertCount(1, glob($this->testDir . '*'));
    }

    private function createModel(string $name, string $tempName, string $type): Model
    {
        $model = new class extends Model {
            use FileTrait;

            public ?UploadedFile $imageFile = null;
            public string $image = '';
            public bool $isNewRecord = true;
        };
        $model->imageFile = $this->createUpload($name, $tempName, $type);

        return $model;
    }

    private function createUpload(string $name, string $tempName, string $type): UploadedFile
    {
        return new UploadedFile([
            'name' => $name,
            'tempName' => $tempName,
            'type' => $type,
            'size' => filesize($tempName),
            'error' => UPLOAD_ERR_OK,
            'tempResource' => fopen($tempName, 'rb'),
        ]);
    }

    private function createTempFile(string $extension): string
    {
        $path = sys_get_temp_dir() . '/file_trait_' . uniqid('', true) . '.' . $extension;
        touch($path);
        $this->tempFiles[] = $path;

        return $path;
    }

    private function generateVideo(string $path): void
    {
        if (!function_exists('exec')) {
            self::markTestSkipped('PHP exec() is unavailable.');
        }

        $command = sprintf(
            'ffmpeg -y -hide_banner -loglevel error -f lavfi -i testsrc=duration=1:size=320x240:rate=24 ' .
            '-f lavfi -i sine=frequency=440:duration=1 -c:v libx264 -pix_fmt yuv420p -c:a aac %s 2>&1',
            escapeshellarg($path)
        );
        $output = [];
        $exitCode = 1;
        exec($command, $output, $exitCode);
        if ($exitCode !== 0) {
            self::markTestSkipped('FFmpeg is unavailable: ' . implode("\n", $output));
        }
    }
}
