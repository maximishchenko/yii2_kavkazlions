<?php

declare(strict_types=1);

namespace common\modules\content\enums;

use Yii;

enum MediaType: string
{
    case Image = 'image';
    case Video = 'video';

    public function label(): string
    {
        return match ($this) {
            self::Image => Yii::t('app', 'Image'),
            self::Video => Yii::t('app', 'Video'),
        };
    }
}
