<?php

/** @var backend\modules\management\models\User $model */

use backend\modules\management\models\User;

/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'status')->dropDownList(User::getStatusesArray(), ['prompt' => '']) ?>

</div>
<div class="col-md-6">
    <?= $form->field($model, 'newPassword')->passwordInput() ?>
    <?= $form->field($model, 'repeatPassword')->passwordInput() ?>
</div>