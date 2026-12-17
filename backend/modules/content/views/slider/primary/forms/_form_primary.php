<?php

/** @var backend\modules\content\models\Slider $model */

use common\modules\content\enums\UrlTargets;

/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'sort')->textInput(['maxlength' => true, 'type' => 'number']) ?>
    <?= $form->field($model, 'status')->checkbox() ?>
</div>
<div class="col-md-6">
    <?= $form->field($model, 'url')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'url_target')->dropDownList(UrlTargets::getTargetsArray(), ['prompt' => '-']) ?>
    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>
</div>