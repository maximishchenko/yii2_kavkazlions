<?php

use frontend\components\FragmentCache;

/** @var yii\web\View $this */
/** @var frontend\models\ChroniclesCategory $category */
/** @var frontend\models\ChroniclesCategory[] $categories */
/** @var int $year */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\widgets\LinkPager;
use yii\widgets\ListView;

$this->title = Yii::t('app', 'Chronicle Category Title {name}', ['name' => $category->name]) . ' — ' . Yii::t('app', 'Archive {year}', ['year' => $year]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Chronicles'), 'url' => ['/chronicles']];
$this->params['breadcrumbs'][] = ['label' => $category->name, 'url' => ['/chronicles/view', 'slug' => $category->slug]];
$this->params['breadcrumbs'][] = (string) $year;
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>
<?php extract($loadFragmentData(), EXTR_SKIP); ?>

<div class="chronicles-year-head">
    <h1 class="page-title">
        <?= Yii::t('app', 'Archive {year}', ['year' => $year]) ?>
    </h1>
    <?= $this->render('_sidebar', ['categories' => $categories, 'category' => $category]) ?>
</div>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_chronicle',
    'layout' => '{items}',
    'options' => ['tag' => 'div', 'class' => 'cards chronicles-cards'],
    'itemOptions' => ['tag' => 'article', 'class' => 'card', 'data-animate' => true],
    'emptyText' => '',
]) ?>
<?= LinkPager::widget(['pagination' => $dataProvider->getPagination()]) ?>

<?php $this->endCache(); ?>
<?php endif; ?>
