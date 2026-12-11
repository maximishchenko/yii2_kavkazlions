<?php

declare(strict_types=1);

namespace backend\modules\content\models;

use common\modules\content\models\ChroniclesMedia as CommonChroniclesMedia;
use backend\modules\content\models\query\ChroniclesMediaQuery;
use backend\traits\FileTrait;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "{{%chronicles_media}}".
 *
 * @property int $id
 * @property int $chronicle_id
 * @property string $media
 * @property string $media_type
 *
 * @property Chronicles $chronicles
 */
class ChroniclesMedia extends CommonChroniclesMedia
{
    use FileTrait;

    /**
     * Загрузка единстенного изображения
     * 
     * @var mixed | null $mediaFile
     */
    public $mediaFile = null;
    
    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
        ]);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
        ]);
    }

    public function getChronicles(): ActiveQuery
    {
        return $this->hasOne(Chronicles::class, ['id' => 'chronicle_id']);
    }

    public static function find(): ChroniclesMediaQuery
    {
        return new ChroniclesMediaQuery(get_called_class());
    }

    public function beforeValidate(): bool
    {
        if ($this->mediaFile instanceof \yii\web\UploadedFile) {
            $this->media = $this->mediaFile->name;
            $this->media_type = static::detectMediaType($this->mediaFile->name);
        } elseif (empty($this->media_type) && !empty($this->media)) {
            $this->media_type = static::detectMediaType($this->media);
        }

        return parent::beforeValidate();
    }

    public function beforeSave($insert): bool
    {
        if (parent::beforeSave($insert)) {
            $this->uploadFile("mediaFile", "media", self::UPLOAD_PATH);
            return true;
        }
        return false;
    }

    public function beforeDelete(): bool
    {

        if (parent::beforeDelete()) {
            
            /**
             * Удаление файла изображения
             */
            $this->deleteSingleFile('media', self::UPLOAD_PATH);
            
            return true;
        } else {
            return false;
        }
    }

}
