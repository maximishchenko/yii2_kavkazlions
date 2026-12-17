<?php

/** @var yii\web\View $this */
/** @var frontend\models\Advantages[] $advantages */
/** @var frontend\models\ChroniclesCategory[] $categories */
/** @var frontend\models\Contacts[] $contacts */
/** @var frontend\models\Events[] $events */
/** @var frontend\models\Slider[] $sliders */

use common\modules\content\enums\MediaType;
use common\modules\content\enums\UrlTargets;
use frontend\assets\SwiperAsset;
use frontend\models\Slider;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

$this->title = Yii::t('app', 'Main Page Title');

$categories = array_values(array_filter($categories, fn($category) => !empty($category->chronicles)));
?>
<?php if ($sliders): ?>
    <section class="hero" aria-label="<?= Yii::t('app', 'Gallery') ?>">
        <div class="slider">
            <div class="slider-track">
                <?php foreach ($sliders as $n => $slide): ?>
                    <?php
                    $isVideo = $slide->media_type === MediaType::Video->value;
                    $mediaUrl = '/' . Slider::UPLOAD_PATH . $slide->media;
                    $description = trim((string) $slide->description);
                    $url = trim((string) $slide->url);

                    $mediaContent = $isVideo
                        ? Html::tag('video', Html::tag('source', '', ['src' => $mediaUrl]), [
                            'class' => 'slide-media',
                            'muted' => true,
                            'playsinline' => true,
                            'preload' => 'metadata',
                            'aria-hidden' => 'true',
                        ])
                        : Html::img($mediaUrl, [
                            'class' => 'slide-img',
                            'alt' => '',
                            'loading' => $n === 0 ? null : 'lazy',
                            'decoding' => 'async',
                        ]);

                    $caption = Html::tag('h2', Html::encode($slide->name), ['class' => 'slide-title']);
                    if ($description !== '') {
                        $description = HtmlPurifier::process($description, [
                            'HTML.Allowed' => 'p,br,strong,b,em,i,u,ul,ol,li',
                        ]);
                        $caption .= Html::tag('div', $description, ['class' => 'slide-description']);
                    }

                    $slideContent = $mediaContent . Html::tag('div', $caption, ['class' => 'slide-caption' . ($n === 0 ? ' slide-caption--intro' : '')]);
                    $slideOptions = ['class' => 'slide' . ($isVideo ? ' slide-video' : '') . ($n === 0 ? ' is-active' : '')];

                    if ($url !== '') {
                        $target = UrlTargets::tryFrom((string) $slide->url_target) ?? UrlTargets::TARGET_SELF;
                        $slideOptions['target'] = $target->value;
                        $slideOptions['rel'] = $target === UrlTargets::TARGET_BLANK ? 'noopener' : null;
                        echo Html::a($slideContent, $url, $slideOptions);
                    } else {
                        echo Html::tag('div', $slideContent, $slideOptions);
                    }
                    ?>
                <?php endforeach; ?>
            </div>
            <?php if (count($sliders) > 1): ?>
                <div class="slider-dots"></div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
<div class="site-index">
    <?= $this->render('@frontend/views/calendar/_announces', ['models' => $events, 'animate' => true]) ?>
    <?= $this->render('@frontend/views/calendar/_map', ['models' => $events]) ?>

    <?php if ($advantages): ?>
        <section class="home-benefits" aria-labelledby="benefits-title" data-animate>
            <div class="section-title">
                <h2 id="benefits-title"><?= Yii::t('app', 'Our Advantages') ?></h2>
            </div>
            <div class="benefits-slider" data-benefits-slider aria-label="<?= Yii::t('app', 'School Advantages') ?>">
                <div class="benefits-viewport">
                    <div class="benefits-track">
                        <?php foreach ($advantages as $advantage): ?>
                            <?php
                            $imageContent = '';

                            if ($imageUrl = $advantage->getImageUrl()) {
                                $image = '';

                                if ($webpUrl = $advantage->getImageWebpUrl()) {
                                    $image .= Html::tag('source', '', ['srcset' => $webpUrl, 'type' => 'image/webp']);
                                }

                                $image .= Html::img($imageUrl, ['alt' => $advantage->name, 'loading' => 'lazy']);

                                $imageContent = Html::tag('picture', $image);
                            }
                            ?>
                            <article class="card benefits-slide">
                                <?= Html::tag('div', $imageContent, [
                                    'class' => 'card-img',
                                    'aria-hidden' => $imageContent ? null : 'true',
                                ]) ?>
                                <div class="card-body">
                                    <h3><?= Html::encode($advantage->name) ?></h3>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (count($advantages) > 1): ?>
                    <div class="benefits-controls">
                        <button type="button" class="benefits-btn benefits-prev" aria-label="<?= Yii::t('app', 'Previous Advantage') ?>">‹</button>
                        <button type="button" class="benefits-btn benefits-next" aria-label="<?= Yii::t('app', 'Next Advantage') ?>">›</button>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($categories): ?>
        <section class="chronicles-main-section">
            <div class="section-title" data-animate>
                <h2><?= Yii::t('app', 'Briefly About The Main') ?></h2>
            </div>

            <?php foreach ($categories as $category): ?>
                <?= $this->render('@frontend/views/chronicles/_parallax', ['category' => $category, 'animate' => true]) ?>

                <div class="chronicles-main-block" data-animate>
                    <div class="chronicles-main-block__head">
                        <h3 class="chronicles-main-block__title">
                            <?= Html::a(Html::encode($category->name), ['/chronicles/view', 'slug' => $category->slug]) ?>
                        </h3>
                        <?= Html::a(
                            Yii::t('app', 'All Events') . ' →',
                            ['/chronicles/view', 'slug' => $category->slug],
                            ['class' => 'chronicles-main-block__more']
                        ) ?>
                    </div>

                    <div class="swiper chronicles-main-slider">
                        <?php if (count($category->chronicles) > 1): ?>
                            <button type="button" class="benefits-btn swiper-button-prev" aria-label="<?= Yii::t('app', 'Previous Advantage') ?>">‹</button>
                            <button type="button" class="benefits-btn swiper-button-next" aria-label="<?= Yii::t('app', 'Next Advantage') ?>">›</button>
                        <?php endif; ?>
                        <div class="swiper-wrapper">
                            <?php foreach (array_slice($category->chronicles, 0, 10) as $chronicle): ?>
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
        navigation: {
            nextEl: el.querySelector('.swiper-button-next'),
            prevEl: el.querySelector('.swiper-button-prev'),
        },
    });
});
JS, \yii\web\View::POS_END);
        ?>

        <?php
        $mapPoints = [];
        foreach ($contacts as $contact) {
            if (!is_numeric($contact->latitude) || !is_numeric($contact->longitude)) {
                continue;
            }

            $mapPoints[] = [
                'latitude' => (float) $contact->latitude,
                'longitude' => (float) $contact->longitude,
                'name' => $contact->name,
                'address' => $contact->address,
                'phone' => $contact->phone,
                'email' => $contact->email,
            ];
        }
        ?>
        <div class="section-title" data-animate>
            <h2><?= Yii::t('app', 'Training Locations') ?></h2>
        </div>
        <div class="map-ph" data-animate data-maps-api-key="<?= Yii::$app->configManager->getItemValue('mapApiKey') ?>" data-points="<?= Html::encode(\yii\helpers\Json::encode($mapPoints)) ?>">
            <?= Yii::t('app', 'Map was here') ?>
        </div>
    <?php endif; ?>
</div>
