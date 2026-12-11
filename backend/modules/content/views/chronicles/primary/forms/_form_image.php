<?php

use backend\modules\content\models\Chronicles;
use backend\widgets\SingleImagePreviewWidget;

/** @var backend\modules\content\models\Chronicles $model */
/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-12">
<?= $form->field($model, 'imageFile', ['template' => '{label}<br/> {input} {hint} {error}'])->fileInput() ?>
    <?php if(isset($model->image) && !empty($model->image)): ?>
        <div class="row">
            <?= SingleImagePreviewWidget::widget([
                'id' => $model->id,
                'filePath' => $model->getUrl(Chronicles::UPLOAD_PATH, $model->image),
                'url' => 'delete-image',
                'fancyboxGalleryName' => "SingleCategoryImage",
            ]); ?>
        </div>
    <?php endif; ?>
</div>