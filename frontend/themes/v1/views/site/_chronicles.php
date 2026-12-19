<?php

use frontend\components\ImageHtml as Html;
?>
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

                                        $image .= Html::img($imageUrl, ['model' => $chronicle, 'alt' => $chronicle->name, 'loading' => 'lazy']);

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


    <?php endif; ?>
