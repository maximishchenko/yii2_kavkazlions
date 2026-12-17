<?php

use frontend\models\Events;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Events[]|null $models */

if (!isset($models)) {
    $models = Events::find()->orderBy(['date_start' => SORT_DESC])->all();
}

// Мероприятия, проводимые сегодня (включая начавшиеся ранее)
$today = strtotime('today');
$todayEnd = strtotime('tomorrow') - 1;
$currentEvents = [];
foreach ($models as $model) {
    if ((int) $model->date_start <= $todayEnd && (int) $model->date_end >= $today) {
        $currentEvents[] = $model;
    }
}

// Ближайшие мероприятия относительно текущей даты (не считая идущих сегодня)
$upcoming = [];
foreach ($models as $model) {
    if ((int) $model->date_start > $todayEnd) {
        $upcoming[(int) $model->date_start][] = $model;
    }
}
$nearestEvents = [];
$nearestDate = null;
if (!empty($upcoming)) {
    $nearestDate = min(array_keys($upcoming));
    $nearestEvents = $upcoming[$nearestDate];
}

// Последнее завершённое мероприятие относительно текущей даты
$past = [];
foreach ($models as $model) {
    if ((int) $model->date_end < $today) {
        $past[(int) $model->date_end][] = $model;
    }
}
$pastEvents = [];
if (!empty($past)) {
    $pastDate = max(array_keys($past));
    $pastEvents = $past[$pastDate];
}

$renderEvent = static function (Events $model): void {
    ?>
    <div class="events-announce-item">
        <?php if (!empty($model->image)): ?>
            <img class="events-announce-img" src="/<?= Events::UPLOAD_PATH . Html::encode($model->image) ?>" alt="" loading="lazy">
        <?php endif; ?>
        <?php if (!empty($model->slug)): ?>
            <span class="events-announce-name">
                <?= Html::a(
                    Html::encode($model->name),
                    ['/calendar/' . $model->slug]
                ) ?>
            </span>
        <?php else: ?>
            <span class="events-announce-name"><?= Html::encode($model->name) ?></span>
        <?php endif; ?>
        <span class="events-announce-dates">
            <?= Html::encode(Yii::$app->formatter->asDate($model->date_start)) ?>
            <?php if ((int) $model->date_end !== (int) $model->date_start): ?>
                — <?= Html::encode(Yii::$app->formatter->asDate($model->date_end)) ?>
            <?php endif; ?>
        </span>
    </div>
    <?php
};

if (empty($currentEvents) && empty($nearestEvents) && empty($pastEvents)) {
    return;
}

if (!empty($animate)): ?>
    <div class="section-title home-events-title" data-animate>
        <h2><?= Yii::t('app', 'Events Announcements') ?></h2>
    </div>
<?php endif; ?>

<div class="events-announces"<?= !empty($animate) ? ' data-animate' : '' ?>>

<?php if (!empty($currentEvents)): ?>
    <div class="events-announce events-announce--today">
        <div class="events-announce-label">
            <?= Yii::t('app', 'Calendar Today Events Announce') ?>
        </div>
        <?php foreach ($currentEvents as $model): ?>
            <?php $renderEvent($model); ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($nearestEvents)): ?>
    <div class="events-announce">
        <div class="events-announce-label">
            <?= count($nearestEvents) > 1
                ? Yii::t('app', 'Calendar Next Events Announce')
                : Yii::t('app', 'Calendar Next Event Announce') ?>
        </div>
        <?php foreach ($nearestEvents as $model): ?>
            <?php $renderEvent($model); ?>
        <?php endforeach; ?>
        <?php if ($nearestDate !== null): ?>
            <div class="events-countdown" data-deadline="<?= (int) $nearestDate ?>">
                <div class="events-countdown-cell">
                    <span class="events-countdown-value" data-unit="days">00</span>
                    <span class="events-countdown-label"><?= Yii::t('app', 'Countdown Days') ?></span>
                </div>
                <div class="events-countdown-cell">
                    <span class="events-countdown-value" data-unit="hours">00</span>
                    <span class="events-countdown-label"><?= Yii::t('app', 'Countdown Hours') ?></span>
                </div>
                <div class="events-countdown-cell">
                    <span class="events-countdown-value" data-unit="minutes">00</span>
                    <span class="events-countdown-label"><?= Yii::t('app', 'Countdown Minutes') ?></span>
                </div>
                <div class="events-countdown-cell">
                    <span class="events-countdown-value" data-unit="seconds">00</span>
                    <span class="events-countdown-label"><?= Yii::t('app', 'Countdown Seconds') ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!empty($pastEvents)): ?>
    <div class="events-announce events-announce--past">
        <div class="events-announce-label">
            <?= Yii::t('app', 'Calendar Past Events Announce') ?>
        </div>
        <?php foreach ($pastEvents as $model): ?>
            <?php $renderEvent($model); ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</div>
