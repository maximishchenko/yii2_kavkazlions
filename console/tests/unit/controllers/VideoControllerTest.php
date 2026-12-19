<?php

declare(strict_types=1);

namespace console\tests\unit\controllers;

use common\services\WebmVideoConverter;
use console\controllers\VideoController;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\console\ExitCode;
use yii\db\Connection;
use yii\db\Query;

final class VideoControllerTest extends TestCase
{
    private string $tempDir;
    private string $webDir;
    private ?\yii\base\Application $previousApp;
    private \yii\di\Container $previousContainer;

    protected function setUp(): void
    {
        if (!function_exists('exec') || !(new WebmVideoConverter('ffmpeg'))->isAvailable()) {
            self::markTestSkipped('FFmpeg с libvpx недоступен.');
        }

        $this->previousApp = Yii::$app;
        $this->previousContainer = Yii::$container;

        $this->tempDir = sys_get_temp_dir() . '/video_command_' . uniqid('', true);
        $this->webDir = $this->tempDir . '/frontend/web';
        mkdir($this->webDir . '/uploads/slider', 0775, true);
        mkdir($this->webDir . '/uploads/chronicles-media', 0775, true);
        mkdir($this->tempDir . '/runtime', 0775, true);

        Yii::$container = new \yii\di\Container();
        Yii::setAlias('@frontend', $this->tempDir . '/frontend');
        Yii::setAlias('@console/runtime', $this->tempDir . '/runtime');

        new \yii\console\Application([
            'id' => 'video-command-test',
            'basePath' => dirname(__DIR__, 3),
            'params' => ['ffmpegPath' => 'ffmpeg'],
            'components' => [
                'db' => [
                    'class' => Connection::class,
                    'dsn' => 'sqlite::memory:',
                ],
            ],
        ]);
        Yii::$app->db->createCommand(
            'CREATE TABLE {{%slider}} (id INTEGER PRIMARY KEY AUTOINCREMENT, media VARCHAR(255), media_type VARCHAR(20))'
        )->execute();
        Yii::$app->db->createCommand(
            'CREATE TABLE {{%chronicles_media}} (id INTEGER PRIMARY KEY AUTOINCREMENT, media VARCHAR(255), media_type VARCHAR(20))'
        )->execute();
    }

    protected function tearDown(): void
    {
        Yii::$app = $this->previousApp;
        Yii::$container = $this->previousContainer;
        Yii::setAlias('@frontend', dirname(__DIR__, 4) . '/frontend');
        Yii::setAlias('@console/runtime', dirname(__DIR__, 4) . '/console/runtime');

        if (is_dir($this->tempDir)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($this->tempDir, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($iterator as $item) {
                $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
            }
            rmdir($this->tempDir);
        }
    }

    public function testConvertsPendingVideoUpdatesDbAndDeletesSource(): void
    {
        $this->generateMp4($this->webDir . '/uploads/slider/clip.mp4');
        $id = $this->insertSlider('clip.mp4');
        $doneId = $this->insertSlider('already.webm');

        $controller = new VideoController('video', Yii::$app);
        self::assertSame(ExitCode::OK, $this->runConvert($controller));

        self::assertSame('clip.webm', $this->getMedia($id));
        self::assertSame('already.webm', $this->getMedia($doneId));
        self::assertFileDoesNotExist($this->webDir . '/uploads/slider/clip.mp4');
        self::assertFileExists($this->webDir . '/uploads/slider/clip.webm');
        self::assertCount(1, glob($this->webDir . '/uploads/slider/*'));

        self::assertSame(ExitCode::OK, $controller->actionConvert(1));
        self::assertSame('clip.webm', $this->getMedia($id));
        self::assertCount(1, glob($this->webDir . '/uploads/slider/*'));
    }

    public function testKeepsSourceAndDbRecordWhenConversionFails(): void
    {
        file_put_contents($this->webDir . '/uploads/slider/broken.mp4', 'not-a-real-video');
        $id = $this->insertSlider('broken.mp4');

        $controller = new VideoController('video', Yii::$app);
        self::assertSame(ExitCode::UNSPECIFIED_ERROR, $this->runConvert($controller));

        self::assertSame('broken.mp4', $this->getMedia($id));
        self::assertFileExists($this->webDir . '/uploads/slider/broken.mp4');
        self::assertFileDoesNotExist($this->webDir . '/uploads/slider/broken.webm');
    }

    public function testDryRunLeavesFilesAndDatabaseUntouched(): void
    {
        $this->generateMp4($this->webDir . '/uploads/slider/clip.mp4');
        $id = $this->insertSlider('clip.mp4');

        $controller = new VideoController('video', Yii::$app);
        $controller->dryRun = true;
        self::assertSame(ExitCode::OK, $this->runConvert($controller));

        self::assertSame('clip.mp4', $this->getMedia($id));
        self::assertFileExists($this->webDir . '/uploads/slider/clip.mp4');
        self::assertFileDoesNotExist($this->webDir . '/uploads/slider/clip.webm');
    }

    public function testSkipsRunWhenAnotherProcessHoldsLock(): void
    {
        $lockPath = $this->tempDir . '/runtime/video-convert.lock';
        $handle = fopen($lockPath, 'c');
        self::assertIsResource($handle);
        flock($handle, LOCK_EX);

        try {
            $controller = new VideoController('video', Yii::$app);
            ob_start();
            $exitCode = $controller->actionConvert(1);
            ob_end_clean();
            self::assertSame(ExitCode::OK, $exitCode);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private function runConvert(VideoController $controller, int $limit = 1): int
    {
        ob_start();
        try {
            return $controller->actionConvert($limit);
        } finally {
            ob_end_clean();
        }
    }

    private function insertSlider(string $media): int
    {
        Yii::$app->db->createCommand()->insert('{{%slider}}', [
            'media' => $media,
            'media_type' => 'video',
        ])->execute();

        return (int) Yii::$app->db->getLastInsertID();
    }

    private function getMedia(int $id): string
    {
        return (string) (new Query())->select('media')->from('{{%slider}}')->where(['id' => $id])->scalar();
    }

    private function generateMp4(string $path): void
    {
        $command = 'ffmpeg -y -hide_banner -loglevel error -f lavfi -i testsrc=duration=1:size=320x240:rate=24 ' .
            '-f lavfi -i sine=frequency=440:duration=1 -c:v libx264 -pix_fmt yuv420p -c:a aac ' . escapeshellarg($path);
        exec($command . ' 2>&1', $output, $exitCode);
        self::assertSame(0, $exitCode, implode("\n", $output));
    }
}
