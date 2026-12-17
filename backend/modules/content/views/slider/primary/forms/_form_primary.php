<?php

/** @var backend\modules\content\models\Slider $model */

use common\modules\content\enums\UrlTargets;
use vova07\imperavi\Widget;

/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'sort')->textInput(['maxlength' => true, 'type' => 'number']) ?>
    <?= $form->field($model, 'status')->checkbox() ?>
    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>
</div>
<div class="col-md-6">
    <?= $form->field($model, 'url')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'url_target')->dropDownList(UrlTargets::getTargetsArray(), ['prompt' => '-']) ?>
    <?php
        echo $form->field($model, 'description')->widget(Widget::class, [
            'settings' => [
                'lang' => 'ru',
                'minHeight' => 200,
                // 'imageUpload' => Url::to(['/content/documents/image-upload']),
                // 'fileUpload' => Url::to(['/content/documents/file-upload']),
                'plugins' => [
                    'table',
                    'video',
                    'fullscreen',
                    'formatting',
                    // 'imagemanager',
                    // 'filemanager',
                    'fontcolor',
                ],
                'formatting' => ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
            ],
        ]);
    ?>
</div>