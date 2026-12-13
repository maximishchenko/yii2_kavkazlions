<?php

/** @var yii\web\View $this */
/** @var backend\modules\content\models\Advantages $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'CONTENT_MODULE'), 'url' => ['/content']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Advantages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="advantages-update">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
