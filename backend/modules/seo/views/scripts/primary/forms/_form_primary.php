<?php

/** @var backend\modules\seo\models\Scripts $model */

use common\modules\seo\models\ScriptPositions;

/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'position')->dropDownList(ScriptPositions::getScriptPositionsArray(), ['prompt' => '']) ?>

    <?= $form->field($model, 'sort')->textInput() ?>

    <?= $form->field($model, 'status')->checkbox() ?>
</div>
<div class="col-md-6">
    <?= $form->field($model, 'code')->textarea(['rows' => 6]) ?>
</div>