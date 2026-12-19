<?php

use frontend\components\FragmentCache;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string|null $topParallaxText */
/** @var string|null $bottomParallaxText */
/** @var string|null $topParallaxImageUrl */
/** @var string|null $bottomParallaxImageUrl */

use yii\widgets\ListView;

$this->title = Yii::t('app', 'Documents Title');
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>
<?php
extract($loadFragmentData(), EXTR_SKIP);
?>

<h1 class="page-title">
    <?= $this->title ?>
</h1>

<?= $this->render('_parallax', [
    'position' => 'top',
    'topParallaxText' => $topParallaxText,
    'bottomParallaxText' => $bottomParallaxText,
    'topParallaxImageUrl' => $topParallaxImageUrl,
    'bottomParallaxImageUrl' => $bottomParallaxImageUrl,
]) ?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_category',
    'layout' => '{items}',
    'options' => ['tag' => 'ul', 'class' => 'document-categories'],
    'itemOptions' => ['tag' => 'li', 'class' => 'sponsor-card', 'data-animate' => true],
    'emptyText' => Yii::t('app', 'No categories found.'),
    'emptyTextOptions' => ['tag' => 'li'],
]) ?>

<?= $this->render('_parallax', [
    'position' => 'bottom',
    'topParallaxText' => $topParallaxText,
    'bottomParallaxText' => $bottomParallaxText,
    'topParallaxImageUrl' => $topParallaxImageUrl,
    'bottomParallaxImageUrl' => $bottomParallaxImageUrl,
]) ?>

<?php $this->endCache(); ?>
<?php endif; ?>
