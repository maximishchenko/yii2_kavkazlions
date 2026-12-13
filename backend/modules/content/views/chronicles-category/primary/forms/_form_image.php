<?php

use backend\modules\content\models\ChroniclesCategory;
use backend\widgets\SingleImagePreviewWidget;

/** @var backend\modules\content\models\ChroniclesCategory $model */
/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
<?= $form->field($model, 'imageFile', ['template' => '{label}<br/> {input} {hint} {error}'])->fileInput() ?>
    <?php if(isset($model->image) && !empty($model->image)): ?>
        <div class="row">
            <?= SingleImagePreviewWidget::widget([
                'id' => $model->id,
                'filePath' => $model->getUrl(ChroniclesCategory::UPLOAD_PATH, $model->image),
                'url' => 'delete-image',
                'fancyboxGalleryName' => "SingleCategoryImage",
            ]); ?>
        </div>
    <?php endif; ?>
</div>
<div class="col-md-6">
<?= $form->field($model, 'parallaxImageFile', ['template' => '{label}<br/> {input} {hint} {error}'])->fileInput() ?>
    <?php if(isset($model->parallax_image) && !empty($model->parallax_image)): ?>
        <div class="row">
            <?= SingleImagePreviewWidget::widget([
                'id' => $model->id,
                'filePath' => $model->getUrl(ChroniclesCategory::UPLOAD_PATH, $model->parallax_image),
                'url' => 'delete-image',
                'fancyboxGalleryName' => "SingleCategoryParallaxImage",
            ]); ?>
        </div>
    <?php endif; ?>
</div>