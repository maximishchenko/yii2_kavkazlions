<?php

use frontend\components\FragmentCache;

use frontend\models\PartnerServicesImages;
use yii\helpers\Html;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var frontend\models\search\PartnerServicesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var mixed $sponsorsServices */
/** @var mixed $sponsorsBottomServices */
/** @var string|null $parallaxImageUrl */

$this->title = Yii::t('app', 'Sponsors Partners Services');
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

<section class="home-parallax partners-services-parallax" data-animate<?= $parallaxImageStyle ?>>
    <div class="home-parallax-overlay"></div>
    <div class="home-parallax-content">
        <h2 class="home-parallax-title">
            <?= $sponsorsServices ?>
        </h2>
    </div>
</section>

<div class="layout">
    <div class="content">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'options' => ['class' => 'cards partner-services-list'],
            'itemOptions' => ['tag' => 'article', 'class' => 'card', 'data-animate' => true],
            'itemView' => function ($model) {
                $imageContent = $this->render('../shared/_galleryImages', [
                    'imageUrls' => array_map(
                        static fn ($image) => '/' . PartnerServicesImages::UPLOAD_PATH . $image->image,
                        $model->partnerServicesImages
                    ),
                    'alt' => $model->name,
                ]);

                $bodyContent = Html::tag('h3', Html::encode($model->name));

                $bodyContent .= Html::a('Подробнее', '/sponsors/partners-services/' . $model->slug, ['class' => 'more']);

                return Html::tag('div', $imageContent, [
                        'class' => 'card-img partner-service-gallery',
                        'data-partner-service-gallery' => true,
                    ])
                    . Html::tag('div', $bodyContent, ['class' => 'card-body']);
            },
            'layout' => "{items}\n{pager}",
            'emptyText' => '',
        ]) ?>
    </div>
    <?= $this->render('_sidebar', ['activePage' => 'partners-services']) ?>
</div>

<section class="home-parallax partners-services-parallax" data-animate<?= $parallaxImageStyle ?>>
    <div class="home-parallax-overlay"></div>
    <div class="home-parallax-content">
        <h2 class="home-parallax-title">
            <?= $sponsorsBottomServices ?>
        </h2>
    </div>
</section>

<?php $this->endCache(); ?>
<?php endif; ?>
