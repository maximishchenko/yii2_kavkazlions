<?php

declare(strict_types=1);

namespace frontend\modules\seo;

use yii\base\Module as BaseModule;

final class Module extends BaseModule
{
    public $controllerNamespace = 'frontend\modules\seo\controllers';

    public function init(): void
    {
        parent::init();
    }
}
