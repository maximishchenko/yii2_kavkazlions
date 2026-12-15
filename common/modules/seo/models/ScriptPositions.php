<?php

declare(strict_types=1);

namespace common\modules\seo\models;

use Yii;


enum ScriptPositions: string {

    /**
     * Скрипты перед </head>
     */
    case BEFORE_END_HEAD = 'beforeEndHead';

    /**
     * Скрипты после <body>
     */
    case AFTER_BEGIN_BODY = 'afterBeginBody';

    /**
     * Скрипты перед </body>
     */
    case BEFORE_END_BODY = 'beforeEndBody';

    public static function getScriptPositionsArray(): array
    {
        return [
            static::BEFORE_END_HEAD->value => Yii::t('app', 'Scripts Before End Head'),
            static::AFTER_BEGIN_BODY->value => Yii::t('app', 'Scripts After Begin Body'),
            static::BEFORE_END_BODY->value => Yii::t('app', 'Scripts Before End Body'),
        ];
    }

    public static function getScriptLabelCssClasses(): array
    {
        return [
            static::BEFORE_END_HEAD->value => 'success',
            static::AFTER_BEGIN_BODY->value => 'info',
            static::BEFORE_END_BODY->value => 'warning',
        ];
    }
}
