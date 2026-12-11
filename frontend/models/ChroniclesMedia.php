<?php

declare(strict_types=1);

namespace frontend\models;

use common\modules\content\models\ChroniclesMedia as CommonChroniclesMedia;
use Yii;

class ChroniclesMedia extends CommonChroniclesMedia
{
    public function getMediaUrl(): string
    {
        return '/' . self::UPLOAD_PATH . $this->media;
    }
}
