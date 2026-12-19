<?php

use common\modules\content\enums\MediaType;
use common\modules\content\enums\UrlTargets;
use frontend\models\Slider;
use frontend\components\ImageHtml as Html;
use yii\helpers\HtmlPurifier;
?>
<?php if ($sliders): ?>
    <section class="hero" aria-label="<?= Yii::t('app', 'Gallery') ?>">
        <div class="slider">
            <div class="slider-track">
                <?php foreach ($sliders as $n => $slide): ?>
                    <?php
                    $isVideo = $slide->media_type === MediaType::Video->value;
                    $mediaUrl = Html::versionUrl('/' . Slider::UPLOAD_PATH . $slide->media, $slide->updated_at);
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
                            'model' => $slide,
                            'loading' => $n === 0 ? 'eager' : 'lazy',
                            'fetchpriority' => $n === 0 ? 'high' : null,
                            'decoding' => 'async',
                        ]);

                    $caption = Html::tag('h2', Html::encode($slide->name), ['class' => 'slide-title']);
                    if ($description !== '') {
                        $description = HtmlPurifier::process($description, [
                            'HTML.Allowed' => 'p,br,strong,b,em,i,u,ul,ol,li',
                        ]);
                        $caption .= Html::tag('div', $description, ['class' => 'slide-description']);
                    }

                    if ($url !== '') {
                        $target = UrlTargets::tryFrom((string) $slide->url_target) ?? UrlTargets::TARGET_SELF;
                        $caption .= Html::a(Yii::t('app', 'Read More'), $url, [
                            'class' => 'btn slide-more',
                            'target' => $target->value,
                            'rel' => $target === UrlTargets::TARGET_BLANK ? 'noopener' : null,
                        ]);
                    }

                    $slideContent = $mediaContent . Html::tag('div', $caption, ['class' => 'slide-caption' . ($n === 0 ? ' slide-caption--intro' : '')]);
                    $slideOptions = ['class' => 'slide' . ($isVideo ? ' slide-video' : '') . ($n === 0 ? ' is-active' : '')];

                    echo Html::tag('div', $slideContent, $slideOptions);
                    ?>
                <?php endforeach; ?>
            </div>
            <?php if (count($sliders) > 1): ?>
                <div class="slider-dots"></div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
