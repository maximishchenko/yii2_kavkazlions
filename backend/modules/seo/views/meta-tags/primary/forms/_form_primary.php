<?php

/** @var backend\modules\seo\models\MetaTags $model */

/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'url')->textInput(['maxlength' => true]) ?>
</div>
<div class="col-md-6">
    <?= $form->field($model, 'status')->checkbox() ?>
</div>