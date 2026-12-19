<?php

use frontend\components\FragmentCache;

use common\modules\content\enums\EventLevels;
use frontend\models\Events;
use yii\helpers\Html;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Calendar Title');
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>
<?php
extract($loadFragmentData(), EXTR_SKIP);
?>
<?php
/** @var Events[] $models */
$models = $dataProvider->getModels();

$eventsByYear = [];
foreach ($models as $model) {
    $year = (int) Yii::$app->formatter->asDate($model->date_start, 'yyyy');
    $eventsByYear[$year][] = $model;
}
?>

<h1 class="page-title">
    <?= $this->title ?>
</h1>

<?= $this->render('_announces', ['models' => $models, 'animate' => true]) ?>

<div class="layout full">
    <div class="content">
        <?php if (!empty($eventsByYear)): ?>
            <?php foreach ($eventsByYear as $year => $yearEvents): ?>
                <h2 class="events-year-title"><?= $year ?></h2>
                <div class="events-list">
                    <?php foreach ($yearEvents as $model): ?>
                        <div class="event-card" data-animate>
                            <div class="event-card-head">
                                <span class="event-card-dates">
                                    <?= Html::encode(Yii::$app->formatter->asDate($model->date_start)) ?>
                                    <?php if ((int) $model->date_end !== (int) $model->date_start): ?>
                                        — <?= Html::encode(Yii::$app->formatter->asDate($model->date_end)) ?>
                                    <?php endif; ?>
                                </span>
                                <span class="event-card-name">
                                    <?php if (!empty($model->slug)): ?>
                                        <?= Html::a(
                                            Html::encode($model->name),
                                            ['/calendar/' . $model->slug],
                                            ['class' => 'events-table-link']
                                        ) ?>
                                    <?php else: ?>
                                        <?= Html::encode($model->name) ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="event-card-fields">
                                <div class="event-card-field">
                                    <span class="event-card-label"><?= Yii::t('app', 'Calendar Location') ?>:</span>
                                    <?= Html::encode($model->location) ?>
                                </div>
                                <div class="event-card-field">
                                    <span class="event-card-label"><?= Yii::t('app', 'Calendar Event Level') ?>:</span>
                                    <?= Html::encode(
                                        EventLevels::getLevelsArray()[$model->level]
                                            ?? $model->level
                                    ) ?>
                                </div>
                                <div class="event-card-field">
                                    <span class="event-card-label"><?= Yii::t('app', 'Calendar Event Age') ?>:</span>
                                    <?= Html::encode($model->getAgeRangeText()) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p><?= Yii::t('app', 'Calendar No Events') ?></p>
        <?php endif; ?>

        <?= $this->render('_map', ['models' => $models]) ?>
    </div>
</div>

<?php $this->endCache(); ?>
<?php endif; ?>
