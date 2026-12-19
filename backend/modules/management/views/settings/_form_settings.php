<?php

use backend\modules\management\models\Setting;
use yii\helpers\ArrayHelper;
use backend\widgets\Select2;

/* @var $this yii\web\View */
/** @var backend\modules\management\models\Setting $models **/
/** @var \yii\widgets\ActiveForm $form **/
/** @var string $tab **/

$referenceTab = in_array($tab, [Setting::TAB_MATERIALS, Setting::TAB_IMAGES], true);
$referenceItems = Setting::getReferenceItems($tab);
?>
<?php foreach ($models as $key => $model): ?>
    <?php if (in_array($model->path, Setting::getTabsItems()[$tab])): ?>

        <?php
        $inputOptions = $model->inputOptions;
        $inputType = $referenceTab ? 'select2' : ArrayHelper::remove($inputOptions, 'type');
        ?>
        <div class="<?= $inputType === 'imperavi' ? 'col-md-12' : 'col-md-4' ?>">

            <?php
            $field = $form->field($model, "[{$key}]value")->label(Yii::t('app', $model->label))->hint(Yii::t('app', $model->description));
            switch($inputType) {
                case 'select2':
                    $field->widget(Select2::class, ['items' => $referenceItems]);
                    break;
                case 'phone':
                    $field->widget(\yii\widgets\MaskedInput::class, [
                        'mask' => '+7 (999) 999-99-99',
                    ])->label(Yii::t('app', $model->label))->hint(Yii::t('app', $model->description));
                    break;
                case 'checkbox':
                    $field->checkbox()->label(Yii::t('app', $model->label))->hint(Yii::t('app', $model->description));
                    break;
                case 'textarea':
                    $field->textarea()->label(Yii::t('app', $model->label))->hint(Yii::t('app', $model->description));
                    break;
                case 'dropDown':
                    $field->dropDownList($model->inputOptions['items'])->label(Yii::t('app', $model->label))->hint(Yii::t('app', $model->description));
                    break;
                case 'imperavi':
                    $field->widget(\vova07\imperavi\Widget::class, [
                        'settings' => [
                            'lang' => 'ru',
                            'minHeight' => 200,
                            'plugins' => [
                                'clips',
                                'fullscreen',
                            ],
                        ],
                    ])->label(Yii::t('app', $model->label))->hint(Yii::t('app', $model->description));
                    break;
            }
            echo $field;
            ?>

        </div>

    <?php endif; ?>
<?php endforeach;?>
