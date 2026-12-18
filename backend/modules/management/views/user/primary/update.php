<?php

/** @var yii\web\View $this */
/** @var backend\modules\management\models\User $model */

$this->title = $model->username;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'MANAGEMENT_MODULE'), 'url' => ['/management']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->username;
?>
<div class="user-update">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
