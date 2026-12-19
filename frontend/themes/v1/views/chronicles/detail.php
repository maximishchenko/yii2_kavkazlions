<?php

use frontend\components\FragmentCache;

/** @var yii\web\View $this */
/** @var frontend\models\ChroniclesCategory $category */
/** @var frontend\models\Chronicles $model */
/** @var frontend\models\ChroniclesCategory[] $categories */
/** @var frontend\models\Chronicles[] $latest */

use frontend\assets\FancyboxAsset;
use frontend\models\ChroniclesMedia;
use yii\helpers\Html;

FancyboxAsset::register($this);
$this->registerJs('Fancybox.bind("[data-fancybox]");', \yii\web\View::POS_END);

$this->title = Yii::t('app', 'Chronicle Category Title {name}', ['name' => $category->name]) . ' — ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Chronicles'), 'url' => ['/chronicles']];
$this->params['breadcrumbs'][] = ['label' => $category->name, 'url' => ['/chronicles/view', 'slug' => $category->slug]];
$this->params['breadcrumbs'][] = ['label' => date('Y', (int) $model->published_at), 'url' => ['/chronicles/year', 'slug' => $category->slug, 'year' => date('Y', (int) $model->published_at)]];
$this->params['breadcrumbs'][] = $model->name;
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>
<?php
extract($loadFragmentData(), EXTR_SKIP);

// Read local image headers only when rendering an uncached fragment.
$imageDimensions = static function (string $url): array {
    $path = Yii::getAlias('@frontend/web') . $url;
    $size = is_file($path) ? @getimagesize($path) : false;

    return $size ? ['width' => $size[0], 'height' => $size[1]] : [];
};
?>

<div class="layout" data-animate>
    <div class="content">
        <div class="chronicle-detail">
    <div class="chronicle-detail__media">
        <?php if ($imageUrl = $model->getImageUrl()): ?>
            <div class="chronicle-detail__image">
                <a href="<?= Html::encode($imageUrl) ?>" data-fancybox="chronicle-media" data-caption="<?= Html::encode($model->name) ?>" class="chronicle-detail__image-link">
                    <picture>
                        <?php if ($webpUrl = $model->getImageWebpUrl()): ?>
                            <source srcset="<?= Html::encode($webpUrl) ?>" type="image/webp">
                        <?php endif; ?>
                        <?= Html::img($imageUrl, array_merge($imageDimensions($imageUrl), [
                            'alt' => $model->name,
                            'loading' => 'eager',
                            'fetchpriority' => 'high',
                        ])) ?>
                    </picture>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="chronicle-detail__info">
        <h1 class="page-title">
            <?= Html::encode($model->name) ?>
        </h1>
        <div class="prose">
            <?= Html::decode($model->description) ?>
        </div>
    </div>
</div>

    </div>
    <?= $this->render('_sidebar', ['categories' => $categories, 'category' => $category]) ?>
</div>

<?php if ($model->chroniclesMedia): ?>
    <div class="chronicle-gallery" data-animate>
        <?php foreach ($model->chroniclesMedia as $media): ?>
            <?php if ($media->media_type === ChroniclesMedia::MEDIA_TYPE_VIDEO): ?>
                <?= Html::tag('video', '', [
                    'src' => $media->getMediaUrl(),
                    'class' => 'chronicle-gallery__item',
                    'controls' => true,
                    'preload' => 'metadata',
                ]) ?>
            <?php else: ?>
                <a href="<?= Html::encode($media->getMediaUrl()) ?>" data-fancybox="chronicle-media" data-caption="<?= Html::encode($model->name) ?>" class="chronicle-gallery__link">
                    <?= Html::img($media->getMediaUrl(), array_merge($imageDimensions($media->getMediaUrl()), [
                        'class' => 'chronicle-gallery__item',
                        'alt' => $model->name,
                        'loading' => 'lazy',
                    ])) ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->render('_parallax', ['category' => $category, 'animate' => true]) ?>

<?php if ($latest): ?>
    <section class="chronicle-news benefits-slider" data-benefits-slider data-animate>
        <h2 class="section-title"><?= Yii::t('app', 'Latest News') ?></h2>
        <div class="benefits-viewport">
            <div class="benefits-track">
                <?php foreach ($latest as $item): ?>
                    <?php
                    $imageContent = '';

                    if ($imageUrl = $item->getImageUrl()) {
                        $image = '';

                        if ($webpUrl = $item->getImageWebpUrl()) {
                            $image .= Html::tag('source', '', ['srcset' => $webpUrl, 'type' => 'image/webp']);
                        }

                        $image .= Html::img($imageUrl, array_merge($imageDimensions($imageUrl), ['alt' => $item->name, 'loading' => 'lazy']));

                        $imageContent = Html::tag('picture', $image);
                    }
                    ?>
                    <?= Html::a(
                        Html::tag('div', $imageContent, ['class' => 'card-img' . ($imageContent ? ' card-img--with-image' : '')])
                        . Html::tag('span', Html::encode($item->name), ['class' => 'chronicle-news__name']),
                        ['/chronicles/detail', 'slug' => $item->category->slug, 'chronicleSlug' => $item->slug],
                        ['class' => 'benefits-slide chronicle-news__slide']
                    ) ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="benefits-controls">
            <button type="button" class="benefits-btn benefits-prev" aria-label="Назад">‹</button>
            <button type="button" class="benefits-btn benefits-next" aria-label="Вперёд">›</button>
        </div>
    </section>
<?php endif; ?>

<?php $this->endCache(); ?>
<?php endif; ?>
