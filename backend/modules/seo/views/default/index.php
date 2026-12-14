<?php

/** @var yii\web\View $this */

$this->title = Yii::t('app', 'SEO_MODULE');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="seo-default-index">
    <?= $this->render('_items'); ?>
</div>
