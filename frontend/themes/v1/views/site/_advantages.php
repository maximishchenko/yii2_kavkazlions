<?php

use frontend\components\ImageHtml as Html;
?>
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

                                $image .= Html::img($imageUrl, ['model' => $advantage, 'alt' => $advantage->name, 'loading' => 'lazy']);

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
