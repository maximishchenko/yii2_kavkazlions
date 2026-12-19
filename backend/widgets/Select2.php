<?php

declare(strict_types=1);

namespace backend\widgets;

use backend\assets\Select2Asset;
use Yii;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\widgets\InputWidget;

final class Select2 extends InputWidget
{
    public array $items = [];

    public function run(): string
    {
        $value = $this->hasModel() ? Html::getAttributeValue($this->model, $this->attribute) : $this->value;
        $items = $this->items;
        // Keep an old reference visible instead of silently clearing it on save.
        if ($value !== null && $value !== '' && !array_key_exists($value, $items)) {
            $items[$value] = 'ID ' . $value . ' — ' . Yii::t('app', 'Record not found');
        }

        $this->options['prompt'] = '';
        Html::addCssClass($this->options, 'form-control');
        Select2Asset::register($this->view);
        $id = Json::htmlEncode($this->options['id']);
        $options = Json::htmlEncode([
            'theme' => 'bootstrap4',
            'width' => '100%',
            'language' => 'ru',
            'placeholder' => Yii::t('app', 'Select a record'),
            'allowClear' => true,
            'minimumResultsForSearch' => 0,
        ]);
        $this->view->registerJs("jQuery(document.getElementById($id)).select2($options);");

        return $this->hasModel()
            ? Html::activeDropDownList($this->model, $this->attribute, $items, $this->options)
            : Html::dropDownList($this->name, $value, $items, $this->options);
    }
}
