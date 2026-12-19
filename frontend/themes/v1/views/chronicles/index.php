<?php

use frontend\components\FragmentCache;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string|null $topParallaxText */
/** @var string|null $bottomParallaxText */
/** @var string|null $topParallaxImageUrl */
/** @var string|null $bottomParallaxImageUrl */

use yii\widgets\ListView;

$this->title = Yii::t('app', 'Chronicles Title');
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

<?= $this->render('_index_parallax', ['position' => 'top'] + $parallaxParams) ?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'layout' => "{items}\n{pager}",
    'options' => [
        'tag' => 'div',
        'class' => 'cards chronicles-list',
    ],
    'itemOptions' => [
        'tag' => 'article',
        'class' => 'card',
        'data-animate' => true,
    ],
    'emptyText' => '',
]) ?>

<?= $this->render('_index_parallax', ['position' => 'bottom'] + $parallaxParams) ?>

<?php $this->endCache(); ?>
<?php endif; ?>
