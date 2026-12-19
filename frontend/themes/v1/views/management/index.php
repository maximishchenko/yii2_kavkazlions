<?php

use frontend\components\FragmentCache;

use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var frontend\models\search\ManagementCompanySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string|null $topParallaxText */
/** @var string|null $bottomParallaxText */
/** @var string|null $topParallaxImageUrl */
/** @var string|null $bottomParallaxImageUrl */

$this->title = Yii::t('app', 'Management Title');
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>
<?php
extract($loadFragmentData(), EXTR_SKIP);
$parallaxParams = [
    'topParallaxText' => $topParallaxText,
    'bottomParallaxText' => $bottomParallaxText,
    'topParallaxImageUrl' => $topParallaxImageUrl,
    'bottomParallaxImageUrl' => $bottomParallaxImageUrl,
];
?>

<h1 class="page-title">
    <?= $this->title ?>
</h1>

<?= $this->render('_parallax', ['position' => 'top'] + $parallaxParams) ?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'layout' => "{items}\n{pager}",
    'options' => [
        'tag' => 'div',
        'class' => 'people grid-3 companies',
    ],
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'person',
        'data-animate' => true,
    ],
    'emptyText' => Yii::t('app', 'Management Companies Not Found'),
    'emptyTextOptions' => ['class' => 'management-companies__empty'],
]) ?>

<?= $this->render('_parallax', ['position' => 'bottom'] + $parallaxParams) ?>

<?php $this->endCache(); ?>
<?php endif; ?>
