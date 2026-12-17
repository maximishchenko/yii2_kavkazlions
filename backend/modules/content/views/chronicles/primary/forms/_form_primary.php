<?php

use vova07\imperavi\Widget;
use yii\helpers\Url;
use kartik\datetime\DateTimePicker;

/** @var backend\modules\content\models\Chronicles $model */
/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'category_id')->dropDownList($model->getChronilesCategoriesItems(), ['prompt' => '-']) ?>

    <?php
        echo '<label class="control-label">' . $model->getAttributeLabel('published_at') . '</label>';
        echo DateTimePicker::widget([
            'model' => $model,
            'attribute' => 'published_at',
            'options' => ['placeholder' => $model->getAttributeLabel('published_at')],
            'pluginOptions' => [
                'autoclose' => true,
                'minView' => 2,
                'format' => 'dd.mm.yyyy'
            ]
        ]); 
        echo "<br>";
    ?>
    
    <?php // echo $form->field($model, 'sort')->textInput(['maxlength' => true, 'type' => 'number']) ?>
    <?= $form->field($model, 'status')->checkbox() ?>
</div>
<div class="col-md-6">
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
    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>
</div>
