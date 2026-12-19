<?php

use frontend\components\FragmentCache;

use yii\helpers\Html;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var frontend\models\DocumentsCategory $category */
/** @var yii\data\ActiveDataProvider $categories */
/** @var yii\data\ActiveDataProvider $documents */
/** @var frontend\models\DocumentsCategory[] $rootCategories */
/** @var string|null $topParallaxText */
/** @var string|null $bottomParallaxText */
/** @var string|null $topParallaxImageUrl */
/** @var string|null $bottomParallaxImageUrl */

$this->title = $category->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Documents Title'), 'url' => ['/documents/index']];
foreach (array_slice($category->breadcrumbLinks, 0, -1) as $link) {
    $this->params['breadcrumbs'][] = $link;
}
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

<h1 class="page-title"><?= Html::encode($this->title) ?></h1>

<?= $this->render('_parallax', ['position' => 'top'] + $parallaxParams) ?>

<div class="layout">
<div class="content">
<?php if ($categories->getCount() > 0): ?>
    <?= ListView::widget([
        'dataProvider' => $categories,
        'itemView' => '_category',
        'layout' => '{items}',
        'options' => ['tag' => 'ul', 'class' => 'document-categories'],
        'itemOptions' => ['tag' => 'li', 'class' => 'sponsor-card', 'data-animate' => true],
    ]) ?>
<?php endif; ?>
<?php if ($documents->getCount() > 0): ?>
    <h2 class="section-title"><?= Yii::t('app', 'Documents') ?></h2>
    <?= ListView::widget([
        'dataProvider' => $documents,
        'itemView' => static function ($model) {
            return Html::a(Html::encode($model->name), ['/documents/view', 'slug' => $model->slug]);
        },
        'layout' => '{items}',
        'options' => ['tag' => 'ul', 'class' => 'doc-list document-links'],
        'itemOptions' => ['tag' => 'li', 'data-animate' => true],
    ]) ?>
<?php endif; ?>
</div>
<?= $this->render('_sidebar', ['rootCategories' => $rootCategories, 'category' => $category]) ?>
</div>

<?= $this->render('_parallax', ['position' => 'bottom'] + $parallaxParams) ?>

<?php $this->endCache(); ?>
<?php endif; ?>
