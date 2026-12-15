<?php

/** @var yii\web\View $this */
/** @var backend\modules\seo\models\Redirects $model */

$this->title = Yii::t('app', 'Create new record');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Seo Module'), 'url' => ['/seo']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Redirects'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="redirects-create">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
