<?php

/** @var yii\web\View $this */
/** @var backend\modules\seo\models\Scripts $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Seo Module'), 'url' => ['/seo']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Scripts'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="scripts-update">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
