<?php

declare(strict_types=1);

namespace console\controllers;

use common\modules\content\models\Events;
use common\services\EventGeocoder;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Query;

final class EventsController extends Controller
{
    /** Заполнить отсутствующие координаты мероприятий по названию города. */
    public function actionGeocode(): int
    {
        $geocoder = Yii::createObject(EventGeocoder::class);
        $events = (new Query())->select(['id', 'location'])->from(Events::tableName())
            ->where(['or', ['latitude' => null], ['longitude' => null]])
            ->orderBy(['id' => SORT_ASC]);
        $updated = $skipped = 0;
        foreach ($events->each() as $event) {
            try {
                $point = $geocoder->fill((int) $event['id'], $event['location']);
            } catch (\RuntimeException | \JsonException $e) {
                $this->stderr($e->getMessage() . PHP_EOL);
                return ExitCode::UNSPECIFIED_ERROR;
            }
            if ($point === null) {
                $skipped++;
            } else {
                $updated++;
            }
        }
        $this->stdout("Обновлено: $updated. Пропущено: $skipped.\n");
        return ExitCode::OK;
    }
}
