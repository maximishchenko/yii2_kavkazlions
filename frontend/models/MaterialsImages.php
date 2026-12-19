<?php

declare(strict_types=1);

namespace frontend\models;

use frontend\components\ImageHtml;

use frontend\models\query\MaterialsImagesQuery;
use common\modules\content\models\MaterialsImages as CommonMaterialsImages;

class MaterialsImages extends CommonMaterialsImages
{
    public static function find(): MaterialsImagesQuery
    {
        return new MaterialsImagesQuery(get_called_class());
    }

    public function getImageUrl(): ?string
    {
        return $this->image ? ImageHtml::versionUrl('/' . self::UPLOAD_PATH . $this->image, $this->updated_at) : null;
    }

}
