<?php

use frontend\components\FragmentCache;

use common\modules\content\enums\EventLevels;
use frontend\assets\FancyboxAsset;
use frontend\models\Events;
use frontend\components\ImageHtml as Html;

/** @var Events $model */

FancyboxAsset::register($this);

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Calendar Title'), 'url' => ['/calendar']];
$this->params['breadcrumbs'][] = $this->title;

$imageUrl = !empty($model->image) ? '/' . Events::UPLOAD_PATH . $model->image : null;

if ($imageUrl !== null) {
    $this->registerJs('Fancybox.bind("[data-fancybox=\'event\']");');
}
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>

<h1 class="page-title">
    <?= Html::encode($model->name) ?>
</h1>

<div class="layout full">
    <div class="content">
        <article class="event-detail" data-animate>
            <div class="event-detail-grid">
                <?php if ($imageUrl !== null): ?>
                    <a class="event-detail-img-link" href="<?= Html::encode($imageUrl) ?>" data-fancybox="event" data-caption="<?= Html::encode($model->name) ?>">
                        <?= Html::img($imageUrl, ['class' => 'event-detail-img', 'model' => $model, 'alt' => $model->name, 'loading' => 'eager', 'fetchpriority' => 'high']) ?>
                    </a>
                <?php endif; ?>

                <table class="events-table">
                    <tbody>
                        <tr>
                            <th><?= Yii::t('app', 'Calendar Dates') ?></th>
                            <td>
                                <?= Html::encode(Yii::$app->formatter->asDate($model->date_start)) ?>
                                <?php if ((int) $model->date_end !== (int) $model->date_start): ?>
                                    — <?= Html::encode(Yii::$app->formatter->asDate($model->date_end)) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th><?= Yii::t('app', 'Calendar Location') ?></th>
                            <td><?= Html::encode($model->location) ?></td>
                        </tr>
                        <tr>
                            <th><?= Yii::t('app', 'Calendar Event Level') ?></th>
                            <td>
                                <?= Html::encode(
                                    EventLevels::getLevelsArray()[$model->level]
                                        ?? $model->level
                                ) ?>
                            </td>
                        </tr>
                        <tr>
                            <th><?= Yii::t('app', 'Calendar Event Age') ?></th>
                            <td><?= Html::encode($model->getAgeRangeText()) ?></td>
                        </tr>
                    </tbody>
                </table>

                <?php if ((int) $model->date_start > strtotime('today')): ?>
                    <div class="event-detail-countdown">
                        <?= $this->render('_countdown', ['deadline' => (int) $model->date_start]) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($model->description)): ?>
                    <div class="event-detail-description prose">
                        <?= Html::optimizeImages($model->description, $model) ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</div>

<?php $this->endCache(); ?>
<?php endif; ?>
