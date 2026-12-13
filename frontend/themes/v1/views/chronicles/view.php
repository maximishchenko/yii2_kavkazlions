<?php

/** @var yii\web\View $this */
/** @var frontend\models\ChroniclesCategory $category */
/** @var frontend\models\ChroniclesCategory[] $categories */
/** @var int[] $years */

use yii\helpers\Html;

$this->title = Yii::t('app', 'Chronicle Category Title {name}', ['name' => $category->name]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Chronicles'), 'url' => ['/chronicles']];
$this->params['breadcrumbs'][] = $category->name;
?>
<h1 class="page-title">
    <?= $this->title ?>
</h1>

<?php if ($parallaxImageUrl = $category->getParallaxImageUrl()): ?>
    <section class="home-parallax chronicle-category-parallax" style="background-image: url('<?= Html::encode($parallaxImageUrl) ?>')">
        <div class="home-parallax-overlay"></div>
        <?php if ($category->parallax_text): ?>
            <div class="home-parallax-content prose"><?= Html::decode($category->parallax_text) ?></div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<div class="layout">
    <div class="content">
        <h2><?= Yii::t('app', 'Archives By Year') ?></h2>

        <?php if ($years): ?>
            <ul class="document-categories">
                <?php foreach ($years as $year): ?>
                    <li class="sponsor-card">
                        <?= Html::beginTag('a', ['href' => \yii\helpers\Url::to(['/chronicles/year', 'slug' => $category->slug, 'year' => $year]), 'class' => 'document-category-link']) ?>
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                            <path d="M4 10a3 3 0 0 1 3-3h8l3 4h15a3 3 0 0 1 3 3v15a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V10Z" fill="var(--brand)"/>
                            <path d="M4 17h32v12a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V17Z" fill="white" fill-opacity=".16"/>
                            <path d="M11 23h18M11 27h12" stroke="white" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span class="sponsor-card-name"><?= Yii::t('app', 'Archive {year}', ['year' => $year]) ?></span>
                        <?= Html::endTag('a') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?= $this->render('_sidebar', ['categories' => $categories, 'category' => $category]) ?>
</div>

<?php if ($parallaxImageUrl): ?>
    <section class="home-parallax chronicle-category-parallax" style="background-image: url('<?= Html::encode($parallaxImageUrl) ?>')">
        <div class="home-parallax-overlay"></div>
        <?php if ($category->parallax_text): ?>
            <div class="home-parallax-content prose"><?= Html::decode($category->parallax_text) ?></div>
        <?php endif; ?>
    </section>
<?php endif; ?>
