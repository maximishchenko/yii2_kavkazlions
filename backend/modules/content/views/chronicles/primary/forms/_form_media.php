<?php

use backend\widgets\SingleImagePreviewWidget;
use backend\modules\content\models\ChroniclesMedia;

/** @var backend\modules\content\models\Chronicles $model */
/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-12">
    <?= $form->field($model, 'mediaFiles[]', ['template' => '{label}<br/> {input} {error}'])->fileInput(['multiple' => true]) ?>
</div>
<?php if(isset($model->chroniclesMedia) && !empty($model->chroniclesMedia)):?>
<ul style="margin: 0; padding: 0;">
    <div id="sortable" class="row" data-url="<?= Yii::$app->urlManager->createAbsoluteUrl('/content/chronicles/save-media-sort'); ?>">
        <?php foreach ($model->chroniclesMedia as $k => $chronicleMedia): ?>
            <?= SingleImagePreviewWidget::widget([
                'id' => $chronicleMedia->id,
                'filePath' => $model->getUrl(ChroniclesMedia::UPLOAD_PATH, $chronicleMedia->media),
                'url' => 'delete-media',
                'fancyboxGalleryName' => "SingleProductImage",
            ]); ?>
        <?php endforeach; ?>
    </div>
</ul>
<?php endif; ?>