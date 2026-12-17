<?php

use backend\widgets\SingleImagePreviewWidget;
use backend\modules\content\models\Slider;

/** @var backend\modules\content\models\Slider $model */
/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-12">
    <?php // echo $form->field($model, 'mediaFile', ['template' => '{label}<br/> {input} {hint} {error}'])->fileInput() ?>
    <?= $form->field($model, 'mediaFile')->label($model->getAttributeLabel('media'))->fileInput(['accept' => 'image/*,video/*']) ?>

    <?php if(isset($model->media) && !empty($model->media)): ?>
        <div class="row">
            <?= SingleImagePreviewWidget::widget([
                'id' => $model->id,
                'filePath' => $model->getUrl(Slider::UPLOAD_PATH, $model->media),
                'url' => 'delete-media',
                'fancyboxGalleryName' => "SingleCategoryImage",
            ]); ?>
        </div>
    <?php endif; ?>
</div>