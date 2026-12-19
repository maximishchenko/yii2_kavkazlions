<?php

declare(strict_types=1);

namespace backend\assets;

use yii\web\AssetBundle;

final class Select2Asset extends AssetBundle
{
    public $sourcePath = '@vendor/almasaeed2010/adminlte/plugins';
    public $css = [
        'select2/css/select2.min.css',
        'select2-bootstrap4-theme/select2-bootstrap4.min.css',
    ];
    public $js = [
        'select2/js/select2.min.js',
        'select2/js/i18n/ru.js',
    ];
    public $depends = ['yii\web\JqueryAsset'];
}
