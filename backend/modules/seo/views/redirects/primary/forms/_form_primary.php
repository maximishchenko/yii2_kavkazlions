<?php

/** @var backend\modules\seo\models\Redirects $model */

use common\modules\seo\models\RedirectCodes;

/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    
    <?= $form->field($model, 'source_url')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'destination_url')->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'status')->checkbox() ?>

</div>
<div class="col-md-6">
    <?= $form->field($model, 'redirect_code')->dropDownList(RedirectCodes::getRedirectCodesArray(), ['prompt' => '']) ?>
    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>
</div>