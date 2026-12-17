<?php

/** @var yii\web\View $this */
/** @var backend\modules\content\models\MaterialsImages $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'CONTENT_MODULE'), 'url' => ['/content']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Materials Images'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="materials-images-update">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
