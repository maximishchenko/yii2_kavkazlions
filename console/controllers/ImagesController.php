<?php

declare(strict_types=1);

namespace console\controllers;

use common\modules\content\models\Advantages;
use common\modules\content\models\Chronicles;
use common\modules\content\models\ChroniclesCategory;
use common\modules\content\models\ChroniclesMedia;
use common\modules\content\models\Events;
use common\modules\content\models\History;
use common\modules\content\models\ManagementCompany;
use common\modules\content\models\ManagementLeader;
use common\modules\content\models\MaterialsImages;
use common\modules\content\models\PartnerServicesImages;
use common\modules\content\models\Slider;
use common\services\WebpImageConverter;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Query;
use yii\helpers\Console;

final class ImagesController extends Controller
{
    public bool $dryRun = false;

    /**
     * @param string $actionID
     * @return string[]
     */
    public function options($actionID): array
    {
        return array_merge(parent::options($actionID), ['dryRun']);
    }

    /**
     * @return array<string, string>
     */
    public function optionAliases(): array
    {
        return ['d' => 'dryRun'];
    }

    /**
     * Переводит записи с jpg/jpeg/png на оптимизированные webp-файлы и удаляет исходные изображения.
     * Предварительный просмотр без изменений: php yii images/convert-to-webp --dryRun=1
     */
    public function actionConvertToWebp(): int
    {
        if (!function_exists('imagewebp')) {
            $this->stderr("В PHP отсутствует поддержка WebP (функция imagewebp).\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $webRoot = realpath((string) Yii::getAlias('@frontend/web'));
        if ($webRoot === false) {
            $this->stderr("Не найден каталог @frontend/web.\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $warning = 'Будут перезаписаны webp-файлы, обновлены записи в БД и удалены исходные jpg/png-файлы.';
        if (!$this->dryRun && !$this->confirm($warning . PHP_EOL . 'Продолжить?')) {
            return ExitCode::OK;
        }

        $converter = Yii::createObject(WebpImageConverter::class);

        $stats = ['converted' => 0, 'linked' => 0, 'skipped' => 0, 'missing' => 0, 'errors' => 0];
        $freedBytes = 0;

        foreach ($this->targets() as [$table, $uploadPath, $columns]) {
            foreach ($columns as $column) {
                $rows = (new Query())
                    ->select(['id', $column])
                    ->from($table)
                    ->where(['not', [$column => null]])
                    ->andWhere(['<>', $column, ''])
                    ->orderBy(['id' => SORT_ASC])
                    ->all();

                foreach ($rows as $row) {
                    $id = (int) $row['id'];
                    $fileName = (string) $row[$column];
                    if (!$this->isJpegOrPng($fileName)) {
                        $stats['skipped']++;
                        continue;
                    }

                    $dir = $webRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $uploadPath);
                    $sourcePath = $dir . $fileName;
                    $webpName = pathinfo($fileName, PATHINFO_FILENAME) . '.webp';
                    $webpPath = $dir . $webpName;
                    $label = $table . '#' . $id . '.' . $column;

                    if (!is_file($sourcePath)) {
                        if (!is_file($webpPath)) {
                            $this->stdout("[$label] Уведомление: файл $fileName не найден в файловой системе — запись пропущена.\n", Console::FG_YELLOW);
                            $stats['missing']++;
                            continue;
                        }
                        if ($this->dryRun || $this->updateFileName($table, $column, $id, $fileName, $webpName)) {
                            $this->stdout("[$label] $fileName -> $webpName (исходник уже удалён, обновлена ссылка)\n");
                            $stats['linked']++;
                        } else {
                            $this->stderr("[$label] Не удалось обновить запись в БД\n", Console::FG_RED);
                            $stats['errors']++;
                        }
                        continue;
                    }

                    $webpSize = is_file($webpPath) ? (int) filesize($webpPath) : 0;
                    $previousSize = (int) filesize($sourcePath) + $webpSize;

                    if ($this->dryRun) {
                        $this->stdout("[$label] $fileName (" . $this->formatBytes($previousSize) . ") -> $webpName, исходник будет удалён\n");
                        $stats['converted']++;
                        continue;
                    }

                    if ($converter->convert($sourcePath) === null || !is_file($webpPath)) {
                        $this->stderr("[$label] Ошибка конвертации: $fileName\n", Console::FG_RED);
                        $stats['errors']++;
                        continue;
                    }

                    if (!$this->updateFileName($table, $column, $id, $fileName, $webpName)) {
                        $this->stderr("[$label] Не удалось обновить запись в БД\n", Console::FG_RED);
                        $stats['errors']++;
                        continue;
                    }

                    if (!@unlink($sourcePath)) {
                        $this->stderr("[$label] Не удалось удалить исходный файл: $fileName\n", Console::FG_RED);
                        $stats['errors']++;
                        continue;
                    }

                    $newSize = (int) filesize($webpPath);
                    $freedBytes += $previousSize - $newSize;
                    $stats['converted']++;
                    $this->stdout("[$label] $fileName -> $webpName (" . $this->formatBytes($newSize) . ")\n", Console::FG_GREEN);
                }
            }
        }

        $this->stdout(sprintf(
            "%sКонвертировано: %d. Привязано к существующему webp: %d. Пропущено (webp/видео): %d. Не найдено: %d. Ошибок: %d. Освобождено: %s.\n",
            $this->dryRun ? '[dry-run] ' : '',
            $stats['converted'],
            $stats['linked'],
            $stats['skipped'],
            $stats['missing'],
            $stats['errors'],
            $this->formatBytes($freedBytes)
        ));

        return $stats['errors'] > 0 ? ExitCode::UNSPECIFIED_ERROR : ExitCode::OK;
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: string[]}>
     */
    private function targets(): array
    {
        return [
            [Advantages::tableName(), Advantages::UPLOAD_PATH, ['image']],
            [Chronicles::tableName(), Chronicles::UPLOAD_PATH, ['image']],
            [ChroniclesCategory::tableName(), ChroniclesCategory::UPLOAD_PATH, ['image', 'parallax_image']],
            [ChroniclesMedia::tableName(), ChroniclesMedia::UPLOAD_PATH, ['media']],
            [Events::tableName(), Events::UPLOAD_PATH, ['image']],
            [History::tableName(), History::UPLOAD_PATH, ['image']],
            [ManagementCompany::tableName(), ManagementCompany::UPLOAD_PATH, ['image', 'backgroundImage']],
            [ManagementLeader::tableName(), ManagementLeader::UPLOAD_PATH, ['image']],
            [MaterialsImages::tableName(), MaterialsImages::UPLOAD_PATH, ['image']],
            [PartnerServicesImages::tableName(), PartnerServicesImages::UPLOAD_PATH, ['image']],
            [Slider::tableName(), Slider::UPLOAD_PATH, ['media']],
        ];
    }

    private function isJpegOrPng(string $fileName): bool
    {
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png'], true);
    }

    private function updateFileName(string $table, string $column, int $id, string $oldName, string $newName): bool
    {
        return Yii::$app->db->createCommand()
            ->update($table, [$column => $newName], ['id' => $id, $column => $oldName])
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
