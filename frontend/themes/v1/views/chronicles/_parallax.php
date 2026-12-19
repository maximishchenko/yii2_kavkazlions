<?php

/** @var yii\web\View $this */
/** @var frontend\models\ChroniclesCategory $category */

use frontend\components\ImageHtml as Html;

if ($parallaxImageUrl = $category->getParallaxImageUrl()): ?>
    <section class="home-parallax chronicle-category-parallax"<?= !empty($animate) ? ' data-animate' : '' ?> style="background-image: url('<?= Html::encode($parallaxImageUrl) ?>')">
        <div class="home-parallax-overlay"></div>
        <?php if ($category->parallax_text): ?>
            <div class="home-parallax-content prose"><?= Html::optimizeImages(Html::decode($category->parallax_text), $category) ?></div>
        <?php endif; ?>
    </section>
<?php endif; ?>
