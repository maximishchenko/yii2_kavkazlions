<?php

/** @var yii\web\View $this */
/** @var string $position 'top' or 'bottom' */
/** @var string|null $topParallaxText */
/** @var string|null $bottomParallaxText */
/** @var string|null $topParallaxImageUrl */
/** @var string|null $bottomParallaxImageUrl */

use yii\helpers\Html;

$isTop = $position === 'top';
$text = $isTop ? $topParallaxText : $bottomParallaxText;
$imageUrl = $isTop ? $topParallaxImageUrl : $bottomParallaxImageUrl;
$imageStyle = $imageUrl
    ? ' style="background-image: url(\'' . Html::encode($imageUrl) . '\')"'
    : '';
?>
<section class="home-parallax chronicles-parallax" data-animate<?= $imageStyle ?>>
    <div class="home-parallax-overlay"></div>
    <div class="home-parallax-content">
        <h2 class="home-parallax-title">
            <?= $text ?>
        </h2>
    </div>
</section>
