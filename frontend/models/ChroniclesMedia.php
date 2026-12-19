<?php

declare(strict_types=1);

namespace frontend\models;

use common\modules\content\models\ChroniclesMedia as CommonChroniclesMedia;
use frontend\components\ImageHtml;
use yii\db\ActiveQuery;

class ChroniclesMedia extends CommonChroniclesMedia
{
    public function getChronicles(): ActiveQuery
    {
        return $this->hasOne(Chronicles::class, ['id' => 'chronicle_id']);
    }

    public function getMediaUrl(): string
    {
        return ImageHtml::versionUrl('/' . self::UPLOAD_PATH . $this->media, $this->chronicles->updated_at ?? null);
    }
}
