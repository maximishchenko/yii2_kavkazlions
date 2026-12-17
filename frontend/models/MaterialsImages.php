<?php

declare(strict_types=1);

namespace frontend\models;

use frontend\modules\content\models\query\MaterialsImagesQuery;
use common\modules\content\models\MaterialsImages as CommonMaterialsImages;

class MaterialsImages extends CommonMaterialsImages
{
    public static function find(): MaterialsImagesQuery
    {
        return (new MaterialsImagesQuery(get_called_class()))->active();
    }

}
