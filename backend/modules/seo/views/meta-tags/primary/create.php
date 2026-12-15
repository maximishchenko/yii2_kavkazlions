<?php

/** @var yii\web\View $this */
/** @var backend\modules\seo\models\MetaTags $model */

$this->title = Yii::t('app', 'Create new record');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Seo Module'), 'url' => ['/seo']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Meta Tags'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="meta-tags-create">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
