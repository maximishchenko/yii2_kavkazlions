<?php

declare(strict_types=1);

namespace console\controllers;

use common\modules\content\models\ChroniclesMedia;
use common\modules\content\models\Slider;
use common\services\WebmVideoConverter;
use Generator;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Query;
use yii\helpers\Console;

final class VideoController extends Controller
{
    public bool $dryRun = false;

    public function options($actionID): array
    {
        return array_merge(parent::options($actionID), ['dryRun']);
    }

    public function optionAliases(): array
    {
        return ['d' => 'dryRun'];
    }

    /**
     * Конвертирует загруженные видео в WebM, обновляет имя файла в БД и удаляет исходник.
     * Запуск по cron: php yii video/convert (по умолчанию обрабатывает 1 файл за запуск, --limit=3, --dryRun=1)
     */
    public function actionConvert(int $limit = 1): int
    {
        $limit = max(1, $limit);

        $lockPath = (string) Yii::getAlias('@console/runtime/video-convert.lock');
        $lockHandle = fopen($lockPath, 'c');
        if ($lockHandle === false || !flock($lockHandle, LOCK_EX | LOCK_NB)) {
            $this->stderr("Другой процесс конвертации видео ещё выполняется.\n", Console::FG_YELLOW);
            if (is_resource($lockHandle)) {
                fclose($lockHandle);
            }
            return ExitCode::OK;
        }

        try {
            $converter = Yii::createObject(WebmVideoConverter::class);
            if (!$this->dryRun && !$converter->isAvailable()) {
                $this->stderr("FFmpeg или кодек libvpx недоступен. Проверьте params['ffmpegPath'] и доступность PHP exec().\n", Console::FG_RED);
                return ExitCode::UNSPECIFIED_ERROR;
            }

            $webRoot = realpath((string) Yii::getAlias('@frontend/web'));
            if ($webRoot === false) {
                $this->stderr("Не найден каталог @frontend/web.\n", Console::FG_RED);
                return ExitCode::UNSPECIFIED_ERROR;
            }

            $stats = ['converted' => 0, 'linked' => 0, 'missing' => 0, 'errors' => 0];
            $processed = 0;

            foreach ($this->findPendingVideos() as [$table, $uploadPath, $id, $fileName]) {
                if ($processed >= $limit) {
                    break;
                }

                $webmName = WebmVideoConverter::getWebmPath($fileName);
                if ($webmName === null || $webmName === $fileName) {
                    continue;
                }

                $dir = $webRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $uploadPath);
                $sourcePath = $dir . $fileName;
                $webmPath = $dir . $webmName;
                $shortTable = str_replace(['{{%', '}}'], '', $table);
                $label = $shortTable . '#' . $id . ' ' . $fileName;

                if (!is_file($sourcePath)) {
                    if (is_file($webmPath)) {
                        if ($this->dryRun || $this->updateFileName($table, $id, $fileName, $webmName)) {
                            $this->stdout("[$label] -> $webmName (исходник отсутствует, обновлена ссылка в БД)\n");
                            $stats['linked']++;
                        } else {
                            $this->stderr("[$label] не удалось обновить запись в БД.\n", Console::FG_RED);
                            $stats['errors']++;
                        }
                    } else {
                        $this->stderr("[$label] файл не найден в файловой системе.\n", Console::FG_YELLOW);
                        $stats['missing']++;
                    }
                    continue;
                }

                if ($this->dryRun) {
                    $this->stdout("[$label] -> $webmName (" . $this->formatBytes((int) filesize($sourcePath)) . ")\n");
                    $stats['converted']++;
                    $processed++;
                    continue;
                }

                $processed++;
                if ($converter->convert($sourcePath) === null || !is_file($webmPath)) {
                    $this->stderr("[$label] ошибка конвертации, исходный файл сохранён.\n", Console::FG_RED);
                    $stats['errors']++;
                    continue;
                }

                if (!$this->updateFileName($table, $id, $fileName, $webmName)) {
                    @unlink($webmPath);
                    $this->stderr("[$label] не удалось обновить запись в БД, созданный WebM удалён.\n", Console::FG_RED);
                    $stats['errors']++;
                    continue;
                }

                if (!@unlink($sourcePath)) {
                    $this->stderr("[$label] запись обновлена, но не удалось удалить исходник: $fileName\n", Console::FG_YELLOW);
                }

                $stats['converted']++;
                $this->stdout("[$label] -> $webmName (" . $this->formatBytes((int) filesize($webmPath)) . ")\n", Console::FG_GREEN);
            }

            $this->stdout(sprintf(
                "%sСконвертировано: %d. Привязано: %d. Не найдено: %d. Ошибок: %d.\n",
                $this->dryRun ? '[dry-run] ' : '',
                $stats['converted'],
                $stats['linked'],
                $stats['missing'],
                $stats['errors']
            ));

            return $stats['errors'] > 0 ? ExitCode::UNSPECIFIED_ERROR : ExitCode::OK;
        } finally {
            flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
        }
    }

    /**
     * @return Generator<int, array{0: string, 1: string, 2: int, 3: string}>
     */
    private function findPendingVideos(): Generator
    {
        $targets = [
            [Slider::tableName(), Slider::UPLOAD_PATH],
            [ChroniclesMedia::tableName(), ChroniclesMedia::UPLOAD_PATH],
        ];

        foreach ($targets as [$table, $uploadPath]) {
            $query = (new Query())
                ->select(['id', 'media'])
                ->from($table)
                ->where(['media_type' => 'video'])
                ->andWhere(['not', ['media' => null]])
                ->andWhere(['<>', 'media', ''])
                ->orderBy(['id' => SORT_ASC]);

            foreach ($query->each() as $row) {
                $fileName = (string) $row['media'];
                $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                if ($extension !== 'webm' && in_array($extension, WebmVideoConverter::VIDEO_EXTENSIONS, true)) {
                    yield [$table, $uploadPath, (int) $row['id'], $fileName];
                }
            }
        }
    }

    private function updateFileName(string $table, int $id, string $oldName, string $newName): bool
    {
        return Yii::$app->db->createCommand()
            ->update($table, ['media' => $newName], ['id' => $id, 'media' => $oldName])
            ->execute() === 1;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' МБ';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 1) . ' КБ';
        }

        return $bytes . ' Б';
    }
}
