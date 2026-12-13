<?php

/** @var yii\web\View $this */
/** @var frontend\models\ChroniclesCategory[] $categories */

use frontend\assets\SwiperAsset;
use yii\helpers\Html;

$this->title = Yii::t('app', 'Main Page Title');

$categories = array_values(array_filter($categories, fn($category) => !empty($category->chronicles)));
?>
<div class="site-index">
    <?php if ($categories): ?>
        <section class="chronicles-main-section">
            <div class="section-title">
                <h2><?= Yii::t('app', 'Briefly About The Main') ?></h2>
            </div>

            <?php foreach ($categories as $category): ?>
                <div class="chronicles-main-block">
                    <h3 class="chronicles-main-block__title">
                        <?= Html::a(Html::encode($category->name), ['/chronicles/view', 'slug' => $category->slug]) ?>
                    </h3>

                    <div class="swiper chronicles-main-slider">
                        <div class="swiper-wrapper">
                            <?php foreach ($category->chronicles as $chronicle): ?>
                                <div class="swiper-slide">
                                    <?php
                                    $imageContent = '';

                                    if ($imageUrl = $chronicle->getImageUrl()) {
                                        $image = '';

                                        if ($webpUrl = $chronicle->getImageWebpUrl()) {
                                            $image .= Html::tag('source', '', ['srcset' => $webpUrl, 'type' => 'image/webp']);
                                        }

                                        $image .= Html::img($imageUrl, ['alt' => $chronicle->name, 'loading' => 'lazy']);

                                        $imageContent = Html::tag('picture', $image);
                                    }

                                    $bodyContent = '';

                                    if ($chronicle->published_at) {
                                        $bodyContent .= Html::tag(
                                            'div',
                                            Yii::$app->formatter->asDate((int) $chronicle->published_at, 'long'),
                                            ['class' => 'card-date']
                                        );
                                    }

                                    $bodyContent .= Html::tag('h4', Html::encode($chronicle->name));

                                    $content = Html::tag(
                                            'div',
                                            $imageContent,
                                            ['class' => 'card-img' . ($imageContent ? ' card-img--with-image' : '')]
                                        )
                                        . Html::tag('div', $bodyContent, ['class' => 'card-body']);

                                    echo Html::a(
                                        $content,
                                        ['/chronicles/detail', 'slug' => $category->slug, 'chronicleSlug' => $chronicle->slug],
                                        ['class' => 'card card-link']
                                    );
                                    ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($category->chronicles) > 1): ?>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <?php
        SwiperAsset::register($this);
        $this->registerJs(<<<'JS'
document.querySelectorAll('.chronicles-main-slider').forEach(function (el) {
    new Swiper(el, {
        slidesPerView: 1.15,
        spaceBetween: 16,
        breakpoints: {
            640: { slidesPerView: 2.2 },
            1024: { slidesPerView: 3.3 },
            1280: { slidesPerView: 4.3 },
        },
        pagination: {
            el: el.querySelector('.swiper-pagination'),
            clickable: true,
        },
        navigation: {
            nextEl: el.querySelector('.swiper-button-next'),
            prevEl: el.querySelector('.swiper-button-prev'),
        },
    });
});
JS, \yii\web\View::POS_END);
        ?>
    <?php endif; ?>
</div>
