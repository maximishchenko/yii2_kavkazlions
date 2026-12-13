<?php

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
<h1 class="page-title">
    <?= Yii::t('app', 'Archive {year}', ['year' => $year]) ?>
</h1>

<div class="layout">
    <div class="content">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => '_chronicle',
            'layout' => '{items}',
            'options' => ['tag' => 'div', 'class' => 'cards chronicles-cards'],
            'itemOptions' => ['tag' => 'article', 'class' => 'card'],
            'emptyText' => '',
        ]) ?>
        <?= LinkPager::widget(['pagination' => $dataProvider->getPagination()]) ?>
    </div>
    <?= $this->render('_sidebar', ['categories' => $categories, 'category' => $category]) ?>
</div>
