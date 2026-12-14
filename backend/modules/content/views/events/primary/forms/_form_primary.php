<?php

use common\modules\content\models\EventLevels;
use kartik\datetime\DateTimePicker;
use vova07\imperavi\Widget;

/** @var backend\modules\content\models\Events $model */
/** @var backend\widgets\BaseActiveForm $form */
?>
<div class="col-md-6">
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'location')->textInput() ?>

    <?= $form->field($model, 'level')->dropDownList(EventLevels::getLevelsArray(), ['prompt' => '']) ?>
    <?= $form->field($model, 'status')->checkbox() ?>

    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>

</div>
<div class="col-md-6">

    <?= $form->field($model, 'age_from')->textInput(['type' => 'number']) ?>

    <?= $form->field($model, 'age_to')->textInput(['type' => 'number']) ?>
    
    <?php
        echo '<label class="control-label">' . $model->getAttributeLabel('date_start') . '</label>';
        echo DateTimePicker::widget([
            'model' => $model,
            'attribute' => 'date_start',
            'options' => ['placeholder' => $model->getAttributeLabel('date_start')],
            'pluginOptions' => [
                'autoclose' => true,
                'minView' => 2,
                'format' => 'dd.mm.yyyy'
            ]
        ]); 
        echo '<div class="form-text text-muted">' . $model->getAttributeHint('date_start') . '</div>';
        echo "<br>";
    ?>
    <?php
        echo '<label class="control-label">' . $model->getAttributeLabel('date_end') . '</label>';
        echo DateTimePicker::widget([
            'model' => $model,
            'attribute' => 'date_end',
            'options' => ['placeholder' => $model->getAttributeLabel('date_end')],
            'pluginOptions' => [
                'autoclose' => true,
                'minView' => 2,
                'format' => 'dd.mm.yyyy'
            ]
        ]); 
        echo '<div class="form-text text-muted">' . $model->getAttributeHint('date_end') . '</div>';
        echo "<br>";
    ?>
    <?php
        echo $form->field($model, 'description')->widget(Widget::class, [
            'settings' => [
                'lang' => 'ru',
                'minHeight' => 200,
                'plugins' => [
                    'table',
                    'video',
                    'fullscreen',
                    'formatting',
                    'imagemanager',
                    'filemanager',
                    'fontcolor',
                ],
                'formatting' => ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
            ],
        ]);
    ?>

</div>