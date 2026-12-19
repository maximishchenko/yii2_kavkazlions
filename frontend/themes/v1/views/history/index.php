<?php

use frontend\components\FragmentCache;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string | null $historyTopParallaxText */
/** @var string | null $historyBottomParallaxText */
/** @var string|null $parallaxImageUrl */

use frontend\assets\FancyboxAsset;
use yii\helpers\Html;
use yii\widgets\ListView;

FancyboxAsset::register($this);
$this->registerJs('Fancybox.bind("[data-fancybox]");', \yii\web\View::POS_END);

$this->title = Yii::t('app', 'History Title');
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

<section class="home-parallax history-parallax" data-animate<?= $parallaxImageStyle ?>>
    <div class="home-parallax-overlay"></div>
    <div class="home-parallax-content">
        <h2 class="home-parallax-title">
            <?= $historyTopParallaxText ?>
        </h2>
    </div>
</section>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'layout' => "{items}\n{pager}",
    'options' => [
        'tag' => 'div',
        'class' => 'history-list',
    ],
    'itemOptions' => static function ($model) {
        return [
            'tag' => 'article',
            'class' => 'history-item' . ($model->image ? '' : ' history-item--no-image'),
            'data-animate' => true,
        ];
    },
    'afterItem' => static function ($model, $key, $index) use ($dataProvider, $parallaxImageUrl, $parallaxImageStyle): ?string {
        if (!$parallaxImageUrl || ($index + 1) % 2 !== 0 || $index >= $dataProvider->getCount() - 1) {
            return null;
        }
        return '<section class="home-parallax history-parallax" data-animate' . $parallaxImageStyle . '>'
            . '<div class="home-parallax-overlay"></div>'
            . '</section>';
    },
    'emptyText' => '',
]) ?>

<section class="home-parallax history-parallax" data-animate<?= $parallaxImageStyle ?>>
    <div class="home-parallax-overlay"></div>
    <div class="home-parallax-content">
        <h2 class="home-parallax-title">
            <?= $historyBottomParallaxText ?>
        </h2>
    </div>
</section>

<?php $this->endCache(); ?>
<?php endif; ?>
