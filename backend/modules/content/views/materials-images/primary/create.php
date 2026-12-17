<?php


/** @var yii\web\View $this */
/** @var backend\modules\content\models\MaterialsImages $model */

$this->title = Yii::t('app', 'Create new record');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'CONTENT_MODULE'), 'url' => ['/content']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Materials Images'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="materials-images-create">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
