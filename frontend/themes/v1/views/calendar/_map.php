<?php

use frontend\models\Events;

/** @var Events[] $models */

$points = [];
foreach ($models as $model) {
    if (!is_numeric($model->latitude) || !is_numeric($model->longitude)
        || abs((float) $model->latitude) > 90 || abs((float) $model->longitude) > 180) {
        continue;
    }

    $key = $model->latitude . ',' . $model->longitude;
    if (!isset($points[$key])) {
        $points[$key] = [
            'coordinates' => [(float) $model->longitude, (float) $model->latitude],
            'name' => trim($model->location),
            'events' => [],
        ];
    }
    $points[$key]['events'][] = $model;
}

echo $this->render('@frontend/views/layouts/includes/_map', [
    'points' => $points,
    'title' => Yii::t('app', 'Calendar Map'),
    'showTitle' => true,
    'isCalendar' => true,
]);
