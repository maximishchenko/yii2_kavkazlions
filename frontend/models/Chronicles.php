<?php

declare(strict_types=1);

namespace frontend\models;

use common\modules\content\models\Chronicles as CommonChronicles;
use frontend\models\query\ChroniclesQuery;
use Yii;

class Chronicles extends CommonChronicles
{
    public static function find(): ChroniclesQuery | array | null
    {
        return (new ChroniclesQuery(get_called_class()))->active();
    }

    public function getCategory(): \yii\db\ActiveQuery
    {
        return $this->hasOne(ChroniclesCategory::class, ['id' => 'category_id']);
    }

    public function getChroniclesMedia(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ChroniclesMedia::class, ['chronicle_id' => 'id'])->orderBy(['sort' => SORT_ASC]);
    }

    public function getImageUrl(): ?string
    {
        return $this->image ? '/' . self::UPLOAD_PATH . $this->image : null;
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
