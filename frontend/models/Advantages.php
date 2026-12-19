<?php

declare(strict_types=1);

namespace frontend\models;

use frontend\components\ImageHtml;

use common\modules\content\models\Advantages as CommonAdvantages;
use frontend\models\query\AdvantagesQuery;
use Yii;

class Advantages extends CommonAdvantages
{
    public static function find(): AdvantagesQuery
    {
        return (new AdvantagesQuery(get_called_class()))->active();
    }

    public function getImageUrl(): ?string
    {
        return $this->image ? ImageHtml::versionUrl('/' . self::UPLOAD_PATH . $this->image, $this->updated_at) : null;
    }

    public function getImageWebpUrl(): ?string
    {
        if (!$this->image) {
            return null;
        }

        $webpFile = preg_replace('/\.(png|jpe?g)$/i', '.webp', $this->image);

        if ($webpFile === $this->image) {
            return null;
        }

        return file_exists(Yii::getAlias('@frontend/web/') . self::UPLOAD_PATH . $webpFile)
            ? ImageHtml::versionUrl('/' . self::UPLOAD_PATH . $webpFile, $this->updated_at)
            : null;
    }
}
