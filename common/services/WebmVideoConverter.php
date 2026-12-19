<?php

declare(strict_types=1);

namespace common\services;

use Yii;

final class WebmVideoConverter
{
    public const CRF = 32;
    public const MAX_DIMENSION = 1920;
    public const VIDEO_EXTENSIONS = [
        'mp4', 'webm', 'avi', 'mov', 'mkv', 'm4v', 'ogv', 'ogg',
        'mpeg', 'mpg', 'wmv', 'flv', '3gp', '3g2', 'ts', 'mts', 'm2ts',
    ];

    /** @var array<string, array<string, true>> */
    private static array $availableEncoders = [];

    public function __construct(private ?string $ffmpegBinary = null)
    {
    }

    public function isAvailable(): bool
    {
        $encoders = $this->getEncoders($this->resolveBinary());

        return $encoders !== null && (isset($encoders['libvpx-vp9']) || isset($encoders['libvpx']));
    }

    /**
     * Конвертирует видео в WebM (VP9/VP8 + Opus/Vorbis), уменьшая разрешение до maxDimension.
     * Исходный файл остаётся на диске — его удаление выполняет вызывающий код после обновления БД.
     */
    public function convert(string $sourcePath, int $crf = self::CRF, int $maxDimension = self::MAX_DIMENSION): ?string
    {
        if (!is_file($sourcePath) || !self::isVideoFile($sourcePath)) {
            return null;
        }

        $binary = $this->resolveBinary();
        $encoders = $this->getEncoders($binary);
        if ($encoders === null) {
            return null;
        }

        $isVp9 = isset($encoders['libvpx-vp9']);
        $videoCodec = $isVp9 ? 'libvpx-vp9' : (isset($encoders['libvpx']) ? 'libvpx' : null);
        $audioCodec = isset($encoders['libopus']) ? 'libopus' : (isset($encoders['libvorbis']) ? 'libvorbis' : null);
        if ($videoCodec === null) {
            Yii::error('WebM conversion failed: neither libvpx-vp9 nor libvpx encoder is available in FFmpeg.', __METHOD__);
            return null;
        }

        $webmPath = self::getWebmPath($sourcePath);
        if ($webmPath === null) {
            return null;
        }
        $isSameFile = $webmPath === $sourcePath;
        $targetPath = $isSameFile ? $sourcePath . '.tmp.webm' : $webmPath;

        $scale = sprintf(
            'scale=%1$d:%1$d:force_original_aspect_ratio=decrease:force_divisible_by=2',
            $maxDimension
        );
        $command = [
            escapeshellarg($binary),
            '-y', '-hide_banner', '-loglevel', 'error',
            '-i', escapeshellarg($sourcePath),
            '-vf', escapeshellarg($scale),
            '-pix_fmt', 'yuv420p',
            '-c:v', $videoCodec,
            '-crf', (string) $crf,
            '-b:v', '0',
            '-deadline', 'realtime',
            '-cpu-used', $isVp9 ? '4' : '5',
        ];
        if ($isVp9) {
            $command = array_merge($command, ['-row-mt', '1']);
        }
        $command = array_merge($command, ['-threads', '2']);
        if ($audioCodec !== null) {
            $command = array_merge($command, ['-c:a', $audioCodec, '-b:a', '96k']);
        } else {
            $command[] = '-an';
        }
        $command = array_merge($command, ['-f', 'webm', escapeshellarg($targetPath)]);

        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $output = [];
        $exitCode = 1;
        exec(implode(' ', $command) . ' 2>&1', $output, $exitCode);

        if ($exitCode !== 0 || !is_file($targetPath) || filesize($targetPath) === 0) {
            if (is_file($targetPath)) {
                unlink($targetPath);
            }
            Yii::error(sprintf(
                'WebM conversion failed for "%s": %s',
                $sourcePath,
                implode("\n", array_slice($output, -10))
            ), __METHOD__);
            return null;
        }

        if ($isSameFile && !rename($targetPath, $webmPath)) {
            unlink($targetPath);
            return null;
        }

        return $webmPath;
    }

    public static function isVideoFile(string $file): bool
    {
        $mimeType = mime_content_type($file);
        if (is_string($mimeType) && str_starts_with($mimeType, 'video/')) {
            return true;
        }
        if (is_string($mimeType) && str_starts_with($mimeType, 'image/')) {
            return false;
        }

        return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), self::VIDEO_EXTENSIONS, true);
    }

    public static function getWebmPath(string $file): ?string
    {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($extension, self::VIDEO_EXTENSIONS, true)) {
            return null;
        }

        return substr($file, 0, -strlen($extension)) . 'webm';
    }

    private function resolveBinary(): string
    {
        return $this->ffmpegBinary
            ?? (string) (Yii::$app->params['ffmpegPath'] ?: 'ffmpeg');
    }

    /**
     * @return array<string, true>|null
     */
    private function getEncoders(string $binary): ?array
    {
        if (!function_exists('exec')) {
            Yii::error('WebM conversion failed: PHP exec() is disabled by hosting configuration (disable_functions).', __METHOD__);
            return null;
        }

        $escapedBinary = escapeshellarg($binary);
        if (!array_key_exists($escapedBinary, self::$availableEncoders)) {
            $output = [];
            $exitCode = 1;
            exec($escapedBinary . ' -hide_banner -encoders 2>&1', $output, $exitCode);
            if ($exitCode !== 0) {
                Yii::error(sprintf(
                    'FFmpeg binary "%s" is not available. Check PATH or set params["ffmpegPath"] to the full binary path.',
                    $binary
                ), __METHOD__);
                return null;
            }

            $encoders = [];
            foreach ($output as $line) {
                if (preg_match('/^\s*[VAS][A-Z.]*\s+(\S+)/', $line, $matches) === 1) {
                    $encoders[$matches[1]] = true;
                }
            }
            self::$availableEncoders[$escapedBinary] = $encoders;
        }

        return self::$availableEncoders[$escapedBinary];
    }
}
