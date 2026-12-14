<?php

/** @var yii\web\View $this */
/** @var backend\modules\content\models\Events $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'CONTENT_MODULE'), 'url' => ['/content']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Events'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="events-update">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
