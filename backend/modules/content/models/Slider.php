<?php

declare(strict_types=1);

namespace backend\modules\content\models;

use common\modules\content\models\Slider as CommonSlider;
use backend\modules\content\models\query\SliderQuery;
use backend\traits\FileTrait;
use common\models\Sort;
use common\models\Status;
use common\modules\content\enums\MediaType;
use common\modules\content\enums\UrlTargets;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

class Slider extends CommonSlider
{
    
    use FileTrait;
    
    /**
     * Изображение или видео для слайда.
     *
     * @var UploadedFile|null $mediaFile
     */
    public $mediaFile = null;
    
    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['name'], 'required'],
            [['name'], 'unique'],
            [['url'], 'url'],
            ['status', 'in', 'range' => array_keys(Status::getStatusesArray())],
            [['sort'], 'default', 'value'=> Sort::DEFAULT_SORT_VALUE->value],
            [['status'], 'default', 'value'=> Status::STATUS_BLOCKED->value],
            ['url_target', 'in', 'range' => array_keys(UrlTargets::getTargetsArray())],
            [['url_target'], 'default', 'value'=> UrlTargets::TARGET_SELF->value],

            [['mediaFile'], 'required',
                'when' => static fn(self $model): bool => empty($model->getOldAttribute('media')),
                'enableClientValidation' => false,
            ],
            [['mediaFile'], 'file',
                'extensions' => 'jpg, jpeg, png, webp, mp4, webm, avi',
                'mimeTypes' => ['image/*', 'video/*'],
                'skipOnEmpty' => true,
            ],
        ]);
    }

    public function beforeValidate(): bool
    {
        if (!$this->mediaFile instanceof UploadedFile) {
            $this->mediaFile = UploadedFile::getInstance($this, 'mediaFile');
        }

        $this->media = $this->getOldAttribute('media') ?: $this->mediaFile?->name;

        return parent::beforeValidate();
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'name' => Yii::t('app', 'Slider Name'),
            'description' => Yii::t('app', 'Slider Description'),
            'url' => Yii::t('app', 'Slider Url'),
            'url_target' => Yii::t('app', 'Slider Url Target'),
            'media' => Yii::t('app', 'Slider Media'),
            'media_type' => Yii::t('app', 'Slider Media Type'),
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'name' => Yii::t('app', 'Slider Name Hint'),
            'media' => Yii::t('app', 'Slider Media Hint'),
            'description' => Yii::t('app', 'Slider Description Hint'),
            'url' => Yii::t('app', 'Slider Url Hint'),
            'url_target' => Yii::t('app', 'Slider Url Target Hint'),
            'media_type' => Yii::t('app', 'Slider Media Type Hint'),
        ]);
    }

    public static function find(): SliderQuery
    {
        return new SliderQuery(get_called_class());
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if (!$this->mediaFile instanceof UploadedFile) {
            return true;
        }

        if (!$this->validate(['mediaFile'])) {
            return false;
        }

        $this->uploadFile('mediaFile', 'media', self::UPLOAD_PATH);

        return $this->setMediaType();
    }

    private function setMediaType(): bool
    {
        $path = $this->getPath(self::UPLOAD_PATH, $this->media);
        $mime = is_file($path) ? mime_content_type($path) : false;
        $type = MediaType::tryFrom(explode('/', (string) $mime, 2)[0]);
        if ($type === null) {
            $this->addError('mediaFile', 'Не удалось сохранить изображение или видео.');
            return false;
        }

        $this->media_type = $type->value;
        return true;
    }

    public function beforeDelete(): bool
    {
        if (parent::beforeDelete()) {
            if ($this->hasErrors()) {
                return false;
            } else {
                $this->deleteSingleFile('media', self::UPLOAD_PATH);
                return true;
            }
        } else {
            return false;
        }
    }
}
