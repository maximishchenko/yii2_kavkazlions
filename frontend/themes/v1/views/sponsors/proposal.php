<?php

use frontend\components\FragmentCache;

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var mixed $sponsorsProposal */
/** @var mixed $sponsorsBottomProposal */
/** @var string|null $parallaxImageUrl */

$this->title = Yii::t('app', 'Sponsors Proposal Title');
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
            <?= Yii::t('app', 'Sponsors Parallax Slogan') ?>
        </h2>
    </div>
</section>

<div class="layout">
    <div class="content">
        <?php if ($sponsorsProposal): ?>
            <div class="prose" data-animate>
                <?= $sponsorsProposal ?>
            </div>
        <?php endif; ?>
    </div>
    <?= $this->render('_sidebar', ['activePage' => 'proposal']) ?>
</div>

<section class="home-parallax sponsors-parallax" data-animate<?= $parallaxImageStyle ?> aria-label="<?= $this->title ?>">
    <div class="home-parallax-overlay"></div>
    <div class="home-parallax-content">
        <h2 class="home-parallax-title">
            <?= $sponsorsBottomProposal ?>
        </h2>
    </div>
</section>

<?php $this->endCache(); ?>
<?php endif; ?>
