<?php

declare(strict_types=1);

namespace console\controllers;

use Yii;
use yii\db\Query;
use yii\helpers\Console;

class FixtureDumpController extends BaseController
{
    /**
     * Выгружает данные таблицы в файл фикстуры.
     *
     * Пример: php yii fixture/dump events events.php
     *
     * @param string $table Имя таблицы.
     * @param string $file Имя файла в common/fixtures/data.
     */
    public function actionDump(string $table, string $file): int
    {
        $rows = (new Query())->from($table)->all();

        if (empty($rows)) {
            $this->stdout("Таблица '{$table}' пуста, файл не создан.\n", Console::FG_YELLOW);
            return self::EXIT_CODE_ERROR;
        }

        $path = Yii::getAlias('@common/fixtures/data/' . $file);
        $data = '<?php' . PHP_EOL . PHP_EOL . 'return ' . var_export($rows, true) . ';' . PHP_EOL;
        file_put_contents($path, $data);

        $this->stdout("Выгружено записей: " . count($rows) . " -> {$path}\n", Console::FG_GREEN);
        return self::EXIT_CODE_NORMAL;
    }
}
