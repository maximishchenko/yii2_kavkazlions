<?php

/** @var yii\web\View $this */
/** @var backend\modules\seo\models\MetaTags $model */

$this->title = $model->url;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Seo Module'), 'url' => ['/seo']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Meta Tags'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="meta-tags-update">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
