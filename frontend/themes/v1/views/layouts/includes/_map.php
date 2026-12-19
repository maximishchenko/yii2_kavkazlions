<?php

use frontend\components\ImageHtml as Html;
use yii\helpers\Json;

/** @var array $points */
/** @var string $title */
/** @var bool $isCalendar */
/** @var bool $showTitle */

if (!$points || !($key = Yii::$app->configManager->getItemValue('mapApiKey'))) {
    return;
}

$controls = [
    'zoom-in' => ['Map Zoom In', 'M5 12h14M12 5v14'],
    'zoom-out' => ['Map Zoom Out', 'M5 12h14'],
    'fit' => ['Map Fit', 'M12 2v3m0 14v3M2 12h3m14 0h3M5 12a7 7 0 1 0 14 0 7 7 0 1 0-14 0M11 12h2'],
    'fullscreen' => ['Map Fullscreen', 'M4 9V4h5m6 0h5v5m0 6v5h-5m-6 0H4v-5'],
];
?>
<section class="club-map" aria-label="<?= Html::encode($title) ?>" data-kind="<?= $isCalendar ? 'events' : 'venues' ?>"
         style="--club-logo-image: url('<?= Html::encode(Html::versionUrl('/images/static/logo.svg')) ?>')">
    <?php if ($showTitle): ?>
        <div class="section-title"><h2><?= Html::encode($title) ?></h2></div>
    <?php endif; ?>
    <div class="club-map__frame" data-maps-api-key="<?= Html::encode($key) ?>">
        <div class="club-map__canvas"></div>
        <div class="club-map__tools" hidden data-collapse="<?= Yii::t('app', 'Map Collapse') ?>">
            <?php foreach ($controls as $action => [$label, $path]): ?>
                <button type="button" data-action="<?= $action ?>" title="<?= Yii::t('app', $label) ?>"
                        aria-label="<?= Yii::t('app', $label) ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $path ?>"/></svg>
                </button>
            <?php endforeach; ?>
        </div>
        <aside class="club-map__panel" hidden>
            <button type="button" class="club-map__close" aria-label="<?= Yii::t('app', 'Map Close') ?>">×</button>
            <div class="club-map__details"></div>
        </aside>
        <?php foreach ($points as $point): ?>
            <template data-coordinates="<?= Json::encode($point['coordinates']) ?>" data-name="<?= Html::encode($point['name']) ?>">
                <h3><?= Html::encode($point['name']) ?></h3>
                <?php if ($isCalendar): ?>
                    <ul>
                        <?php foreach ($point['events'] as $event): ?>
                            <li>
                                <span>
                                    <?= Html::encode(Yii::$app->formatter->asDate($event->date_start)) ?>
                                    <?php if ((int) $event->date_end !== (int) $event->date_start): ?>
                                        — <?= Html::encode(Yii::$app->formatter->asDate($event->date_end)) ?>
                                    <?php endif; ?>
                                </span>
                                <?= $event->slug
                                    ? Html::a(Html::encode($event->name), ['/calendar/' . $event->slug])
                                    : Html::encode($event->name) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <?php $contact = $point['contact']; ?>
                    <p><?= Html::encode($contact->address) ?></p>
                    <?php if ($contact->phone): ?>
                        <p><?= Html::a(Html::encode($contact->phone), 'tel:' . preg_replace('/[^\d+]/', '', $contact->phone)) ?></p>
                    <?php endif; ?>
                    <?php if ($contact->email): ?>
                        <p><?= Html::mailto(Html::encode($contact->email), $contact->email) ?></p>
                    <?php endif; ?>
                    <?= Html::a(Yii::t('app', 'Map Directions'),
                        'https://yandex.ru/maps/?rtext=~' . implode(',', array_reverse($point['coordinates'])),
                        ['class' => 'btn', 'target' => '_blank', 'rel' => 'noopener']) ?>
                <?php endif; ?>
            </template>
        <?php endforeach; ?>
        <div class="club-map__error" hidden role="status"><?= Yii::t('app', 'Map Unavailable') ?></div>
    </div>
    <?php if ($isCalendar): ?>
        <small><?= Yii::t('app', 'Calendar City Coordinates') ?>
            <a href="https://www.geonames.org/">GeoNames</a>
            (<a href="https://creativecommons.org/licenses/by/4.0/">CC BY 4.0</a>)
        </small>
    <?php endif; ?>
</section>
