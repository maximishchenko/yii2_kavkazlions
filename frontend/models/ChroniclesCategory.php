<?php

declare(strict_types=1);

namespace frontend\models;

use common\modules\content\models\ChroniclesCategory as CommonChroniclesCategory;
use frontend\models\query\ChroniclesCategoryQuery;
use Yii;
use yii\db\ActiveQuery;

class ChroniclesCategory extends CommonChroniclesCategory
{
    public function getChronicles(): ActiveQuery
    {
        return $this->hasMany(Chronicles::class, ['category_id' => 'id']);
    }

    public static function find(): ChroniclesCategoryQuery | array | null
    {
        return (new ChroniclesCategoryQuery(get_called_class()))->active();
    }

    public function getImageUrl(): ?string
    {
        return $this->image ? '/' . self::UPLOAD_PATH . $this->image : null;
    }

    public function getParallaxImageUrl(): ?string
    {
        return $this->parallax_image ? '/' . self::UPLOAD_PATH . $this->parallax_image : null;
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
            ? '/' . self::UPLOAD_PATH . $webpFile
            : null;
    }
}
