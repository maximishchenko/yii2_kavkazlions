<?php

/** @var yii\web\View $this */
/** @var backend\modules\seo\models\Redirects $model */

$this->title = $model->source_url;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Seo Module'), 'url' => ['/seo']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Redirects'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="redirects-update">

    <?= $this->render('forms/_form', [
        'model' => $model,
    ]) ?>

</div>
