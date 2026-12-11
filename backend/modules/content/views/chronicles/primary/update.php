<?php

/** @var yii\web\View $this */
/** @var backend\modules\content\models\Chronicles $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'CONTENT_MODULE'), 'url' => ['/content']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Chronicles'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chronicles-update">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
