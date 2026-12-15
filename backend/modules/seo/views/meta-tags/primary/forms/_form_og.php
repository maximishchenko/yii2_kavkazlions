<?php

use common\modules\seo\models\OgTypes;

/** @var backend\modules\seo\models\MetaTags $model */
/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'og_title')->textInput(['maxlength' => true]) ?>

    <?php if ($model->isNewRecord) {
        echo $form->field($model, 'og_sitename')->textInput(['maxlength' => true, 'value' => Yii::$app->urlManager->hostInfo]);
    } else {
        echo $form->field($model, 'og_sitename')->textInput(['maxlength' => true]);
    } ?>

    <?php if ($model->isNewRecord) {
        echo $form->field($model, 'og_url')->textInput(['maxlength' => true, 'value' => Yii::$app->urlManager->hostInfo]);
    } else {
        echo $form->field($model, 'og_url')->textInput(['maxlength' => true]);
    } ?>

    <?= $form->field($model, 'og_type')->dropDownList(OgTypes::getOgTypesArray(), []) ?>
</div>
<div class="col-md-6">
    <?= $form->field($model, 'og_description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'og_image')->textInput(['maxlength' => true]) ?>
</div>