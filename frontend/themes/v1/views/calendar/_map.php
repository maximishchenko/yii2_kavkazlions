<?php

use frontend\models\Events;
use yii\helpers\Html;
use yii\helpers\Json;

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
            'latitude' => (float) $model->latitude,
            'longitude' => (float) $model->longitude,
            'name' => Html::encode(trim($model->location)),
            'events' => [],
        ];
    }
    $dates = Yii::$app->formatter->asDate($model->date_start);
    if ((int) $model->date_end !== (int) $model->date_start) {
        $dates .= ' — ' . Yii::$app->formatter->asDate($model->date_end);
    }
    $name = Html::encode($model->name);
    $points[$key]['events'][] = Html::encode($dates) . '<br>' . ($model->slug
        ? Html::a($name, ['/calendar/' . $model->slug])
        : $name);
}

if (!$points || !($apiKey = Yii::$app->configManager->getItemValue('mapApiKey'))) {
    return;
}
?>
<section class="events-map" hidden>
    <div class="section-title">
        <h2><?= Yii::t('app', 'Calendar Map') ?></h2>
    </div>
    <div class="map-ph" data-maps-api-key="<?= Html::encode($apiKey) ?>"
         data-points="<?= Html::encode(Json::encode(array_values($points))) ?>"></div>
    <small>
        <?= Yii::t('app', 'Calendar City Coordinates') ?>
        <a href="https://www.geonames.org/">GeoNames</a>
        (<a href="https://creativecommons.org/licenses/by/4.0/">CC BY 4.0</a>)
    </small>
</section>
