<?php

use frontend\components\FragmentCache;

/** @var yii\web\View $this */
/** @var frontend\models\ChroniclesCategory $category */
/** @var frontend\models\ChroniclesCategory[] $categories */
/** @var array<int, array{url: string, alt: string}[]> $archives */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Chronicle Category Title {name}', ['name' => $category->name]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Chronicles'), 'url' => ['/chronicles']];
$this->params['breadcrumbs'][] = $category->name;
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>
<?php
extract($loadFragmentData(), EXTR_SKIP);
$archives = \frontend\models\Chronicles::getArchiveImagesByYear((int) $category->id);
?>

<h1 class="page-title">
    <?= $this->title ?>
</h1>

<?= $this->render('_parallax', ['category' => $category, 'animate' => true]) ?>

<div class="layout">
    <div class="content">
        <h2><?= Yii::t('app', 'Archives By Year') ?></h2>

        <?php if ($archives): ?>
            <div class="cards chronicles-cards">
                <?php foreach ($archives as $year => $imageUrls): ?>
                    <a class="card card-link" data-partner-service-gallery data-animate draggable="false"
                       href="<?= Html::encode(Url::to(['/chronicles/year', 'slug' => $category->slug, 'year' => $year])) ?>">
                        <div class="card-img partner-service-gallery">
                            <?= $this->render('../shared/_galleryImages', ['imageUrls' => $imageUrls, 'alt' => $category->name]) ?>
                        </div>
                        <div class="card-body">
                            <h3><?= Html::encode(Yii::t('app', 'Archive {year}', ['year' => $year])) ?></h3>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?= $this->render('_sidebar', ['categories' => $categories, 'category' => $category]) ?>
</div>

<?= $this->render('_parallax', ['category' => $category, 'animate' => true]) ?>

<?php $this->endCache(); ?>
<?php endif; ?>
