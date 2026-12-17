<?php

declare(strict_types=1);

namespace common\modules\seo\enums;

use Yii;


enum OgTypes: string {

    case WEBSITE = 'website';
    
    case ARTICLE = 'article';

    public static function getOgTypesArray(): array
    {
        return [
            static::WEBSITE->value => Yii::t('app', 'Website'),
            static::ARTICLE->value => Yii::t('app', 'Article'),
        ];
    }

    public static function getOgTypeCssClasses(): array
    {
        return [
            static::WEBSITE->value => 'success',
            static::ARTICLE->value => 'info',
        ];
    }
}
