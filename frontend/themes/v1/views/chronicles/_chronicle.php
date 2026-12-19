<?php

/** @var frontend\models\Chronicles $model */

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

$content = Html::tag('div', $imageContent, ['class' => 'card-img' . ($imageContent ? ' card-img--with-image' : '')])
    . Html::tag('div', Html::tag('h3', Html::encode($model->name)), ['class' => 'card-body']);

echo Html::a($content, ['/chronicles/detail', 'slug' => $model->category->slug, 'chronicleSlug' => $model->slug], ['class' => 'card-link']);
