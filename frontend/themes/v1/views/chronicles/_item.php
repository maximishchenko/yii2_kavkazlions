<?php

/** @var frontend\models\ChroniclesCategory $model */

use frontend\components\ImageHtml as Html;

$imageContent = '';

if ($imageUrl = $model->getImageUrl()) {
    $image = '';

    if ($webpUrl = $model->getImageWebpUrl()) {
        $image .= Html::tag('source', '', ['srcset' => $webpUrl, 'type' => 'image/webp']);
    }

    $image .= Html::img($imageUrl, ['model' => $model, 'alt' => $model->name, 'loading' => ($index ?? 0) < 2 ? 'eager' : 'lazy']);

    $imageContent = Html::tag('picture', $image);
}

$bodyContent = Html::tag('h3', Html::encode($model->name));
if ($model->description) {
    $bodyContent .= Html::tag('p', Html::encode(strip_tags($model->description)));
}

$content = Html::tag('div', $imageContent, ['class' => 'card-img' . ($imageContent ? ' card-img--with-image' : '')])
    . Html::tag('div', $bodyContent, ['class' => 'card-body']);

echo Html::a($content, ['/chronicles/view', 'slug' => $model->slug], ['class' => 'card-link']);
