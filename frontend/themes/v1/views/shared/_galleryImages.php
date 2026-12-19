<?php

/** @var array<string|array{url: string, alt: string}> $imageUrls */
/** @var string $alt */

use frontend\components\ImageHtml as Html;
?>
<?php foreach ($imageUrls as $index => $url): ?>
    <?= Html::img(is_array($url) ? $url['url'] : $url, [
        'alt' => is_array($url) ? $url['alt'] : $alt,
        'class' => $index === 0 ? 'is-active' : '',
        'aria-hidden' => $index === 0 ? 'false' : 'true',
        'loading' => 'lazy',
        'draggable' => 'false',
    ]) ?>
<?php endforeach; ?>
<?php if (count($imageUrls) > 1): ?>
    <div class="partner-service-gallery-dots" aria-hidden="true">
        <?php foreach ($imageUrls as $index => $url): ?>
            <span<?= $index === 0 ? ' class="is-active"' : '' ?>></span>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
