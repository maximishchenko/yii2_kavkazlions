<?php

use frontend\components\FragmentCache;

use yii\helpers\Html;
use yii\widgets\ListView;

/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string|null $parallaxImageUrl */

$this->title = Yii::t('app', 'Sponsors Title');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Sponsors'), 'url' => ['/sponsors']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>
<?php
extract($loadFragmentData(), EXTR_SKIP);
$parallaxImageStyle = $parallaxImageUrl
    ? ' style="background-image: url(\'' . Html::encode($parallaxImageUrl) . '\')"'
    : '';
?>

<h1 class="page-title">
    <?= $this->title ?>
</h1>

<section class="home-parallax sponsors-parallax" data-animate<?= $parallaxImageStyle ?> aria-label="<?= $this->title ?>">
    <div class="home-parallax-overlay"></div>
    <div class="home-parallax-content">
        <h2 class="home-parallax-title">
            <?= Yii::t('app', 'Sponsors Index Parallax Slogan') ?>
        </h2>
    </div>
</section>

<div class="layout">
    <div class="content">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'options' => ['class' => 'sponsors-list'],
            'itemOptions' => ['class' => 'sponsor-card', 'data-animate' => true],
            'itemView' => static function ($model) {
                return Html::tag('h2', Html::encode($model->name), ['class' => 'sponsor-card-name']);
            },
            'layout' => "{items}\n{pager}",
            'emptyText' => '',
        ]) ?>
    </div>
    <?= $this->render('_sidebar', ['activePage' => 'index']) ?>
</div>

<section class="home-parallax sponsors-parallax" data-animate<?= $parallaxImageStyle ?> aria-label="<?= Yii::t('app', 'Sponsors Index Parallax Bottom Title') ?>">
    <div class="home-parallax-overlay"></div>
    <div class="home-parallax-content">
        <h2 class="home-parallax-title">
            <?= Yii::t('app', 'Sponsors Index Parallax Bottom Title') ?>
        </h2>
        <p class="home-parallax-subtitle">
            <?= Yii::t('app', 'Sponsors Index Parallax Bottom Subtitle') ?>
        </p>
    </div>
</section>
<?php $this->endCache(); ?>
<?php endif; ?>
