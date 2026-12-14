<?php

declare(strict_types=1);

namespace common\modules\content\models;

use Yii;


enum EventLevels: string {
    case MUNITIPAL = 'munitipal';
    case REGIONAL = 'regional';
    case RUSSIAN = 'russian';
    case WORLD = 'world';

    public static function getLevelsArray(): array
    {
        return [
            self::MUNITIPAL->value => Yii::t('app', 'MUNITIPAL'),
            self::REGIONAL->value => Yii::t('app', 'REGIONAL'),
            self::RUSSIAN->value => Yii::t('app', 'RUSSIAN'),
            self::WORLD->value => Yii::t('app', 'WORLD'),
        ];
    }

    public static function getValuesCssClasses(): array
    {
        return [
            self::MUNITIPAL->value => "success",
            self::REGIONAL->value => "primary",
            self::RUSSIAN->value => "warning",
            self::WORLD->value => "danger",
        ];
    }
}