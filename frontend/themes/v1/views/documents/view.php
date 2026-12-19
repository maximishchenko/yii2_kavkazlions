<?php

use frontend\components\FragmentCache;

use frontend\models\DocumentsAttach;
use frontend\components\ImageHtml as Html;
use yii\helpers\HtmlPurifier;

/** @var yii\web\View $this */
/** @var frontend\models\Documents $document */
/** @var frontend\models\DocumentsCategory|null $category */
/** @var frontend\models\DocumentsCategory[] $rootCategories */
/** @var string|null $topParallaxText */
/** @var string|null $bottomParallaxText */
/** @var string|null $topParallaxImageUrl */
/** @var string|null $bottomParallaxImageUrl */

$this->title = $document->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Documents Title'), 'url' => ['/documents/index']];
if ($category !== null) {
    foreach ($category->breadcrumbLinks as $link) {
        $this->params['breadcrumbs'][] = $link;
    }
}
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if ($this->beginCache('content/' . Yii::$app->controller->route, FragmentCache::pageOptions(__FILE__))): ?>
<?php
extract($loadFragmentData(), EXTR_SKIP);
$parallaxParams = [
    'topParallaxText' => $topParallaxText,
    'bottomParallaxText' => $bottomParallaxText,
    'topParallaxImageUrl' => $topParallaxImageUrl,
    'bottomParallaxImageUrl' => $bottomParallaxImageUrl,
];
?>

<h1 class="page-title"><?= Html::encode($document->name) ?></h1>

<?= $this->render('_parallax', ['position' => 'top'] + $parallaxParams) ?>

<div class="layout">
<div class="content">
<?php if ($document->description): ?>
    <div class="prose" data-animate><?= Html::optimizeImages(HtmlPurifier::process(Html::decode($document->description), static function ($config) {
        $definition = $config->getHTMLDefinition(true);
        $definition->addElement('video', 'Inline', 'Flow', 'Common', [
            'src' => 'URI',
            'controls' => 'Bool',
            'width' => 'Length',
            'height' => 'Length',
            'preload' => 'Enum#none,metadata,auto',
            'poster' => 'URI',
        ]);
        $definition->addElement('source', 'Inline', 'Empty', 'Common', [
            'src' => 'URI',
            'type' => 'Text',
        ]);
    }), $document) ?></div>
<?php endif; ?>
<?php if ($document->attachments): ?>
    <h2 class="section-title"><?= Html::encode(Yii::t('app', 'Attachments')) ?></h2>
    <ul class="doc-list document-links attachment-links">
        <?php foreach ($document->attachments as $attachment): ?>
            <?php if ($attachment->attach): ?>
                <?php
                $extension = pathinfo($attachment->attach, PATHINFO_EXTENSION);
                $downloadName = $attachment->name . ($extension !== '' ? '.' . $extension : '');
                ?>
                <li data-animate>
                    <?= Html::beginTag('a', ['href' => '/' . DocumentsAttach::UPLOAD_PATH . rawurlencode($attachment->attach), 'download' => $downloadName]) ?>
                    <span class="doc-icon" aria-hidden="true">↓</span>
                    <div>
                        <?= Html::encode($attachment->name) ?>
                        <?php if ($attachment->description): ?>
                            <div class="prose"><?= Html::optimizeImages(HtmlPurifier::process(Html::decode($attachment->description), ['HTML.ForbiddenElements' => ['a']]), $attachment) ?></div>
                        <?php endif; ?>
                    </div>
                    <?= Html::endTag('a') ?>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</div>
<?= $this->render('_sidebar', ['rootCategories' => $rootCategories, 'category' => $category]) ?>
</div>

<?= $this->render('_parallax', ['position' => 'bottom'] + $parallaxParams) ?>

<?php $this->endCache(); ?>
<?php endif; ?>
