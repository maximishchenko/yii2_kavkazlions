<?php

/** @var backend\modules\seo\models\MetaTags $model */

/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'meta_title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'meta_keywords')->textInput(['maxlength' => true]) ?>    
</div>
<div class="col-md-6">
    <?= $form->field($model, 'meta_description')->textarea(['rows' => 6]) ?>
</div>