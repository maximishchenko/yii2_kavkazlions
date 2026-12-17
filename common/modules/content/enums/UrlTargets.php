<?php

declare(strict_types=1);

namespace common\modules\content\enums;

use Yii;

enum UrlTargets: string
{
    case TARGET_SELF = '_self';
    case TARGET_BLANK = '_blank';

    public static function getTargetsArray(): array
    {
        return [
            self::TARGET_SELF->value => Yii::t('app', 'Url target self'),
            self::TARGET_BLANK->value => Yii::t('app', 'Url target blank'),
        ];
    }

    public static function getValuesCssClasses(): array
    {
        return [
            self::TARGET_SELF->value => "success",
            self::TARGET_BLANK->value => "primary",
        ];
    }
}
