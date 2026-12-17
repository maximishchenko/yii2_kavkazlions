<?php

/** @var yii\web\View $this */
/** @var int $deadline */

?>
<div class="events-countdown" data-deadline="<?= (int) $deadline ?>">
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
