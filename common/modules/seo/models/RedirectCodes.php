<?php

declare(strict_types=1);

namespace common\modules\seo\models;

use Yii;


enum RedirectCodes: int {

    case CODE_301 = 301;
    case CODE_302 = 302;

    public static function getRedirectCodesArray(): array
    {
        return [
            static::CODE_301->value => Yii::t('app', '301 Redirect'),
            static::CODE_302->value => Yii::t('app', '302 Redirect'),
        ];
    }

    public static function getRedirectCodeCssClasses(): array
    {
        return [
            static::CODE_301->value => 'success',
            static::CODE_302->value => 'info',
        ];
    }
}
