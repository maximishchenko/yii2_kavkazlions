<?php

declare(strict_types=1);

namespace backend\modules\content\models;

use backend\modules\content\models\query\MaterialsImagesQuery;
use backend\traits\FileTrait;
use common\modules\content\models\MaterialsImages as CommonMaterialsImages;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

class MaterialsImages extends CommonMaterialsImages
{
    use FileTrait;
    
    /**
     * Объект изображения логотипа для загрузки.
     *
     * @var mixed | null $imageFile
     */
    public $imageFile = null;
    
    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['imageFile'], 'required',
                'when' => static fn(self $model): bool => empty($model->image),
                'enableClientValidation' => false,
            ],
            [['imageFile'], 'image', 'skipOnEmpty' => true, 'extensions' => 'webp png jpg jpeg', 'maxSize' => 2 * 1024 * 1024],
        ]);
    }

    public function beforeValidate(): bool
    {
        if (!$this->imageFile instanceof UploadedFile) {
            $this->imageFile = UploadedFile::getInstance($this, 'imageFile');
        }

        return parent::beforeValidate();
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'name' => Yii::t('app', 'Materials Images Name'),
            'image' => Yii::t('app', 'Materials Images Image'),
            'comment' => Yii::t('app', 'Materials Images Comment'),
            'imageFile' => Yii::t('app', 'Materials Images Image File'),
        ]);
    }
    
    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'name' => Yii::t('app', 'Materials Images Name Hint'),
            'image' => Yii::t('app', 'Materials Images Image Hint'),
            'comment' => Yii::t('app', 'Materials Images Comment Hint'),
            'imageFile' => Yii::t('app', 'Materials Images Image File Hint'),
        ]);
    }

    public static function find(): MaterialsImagesQuery
    {
        return new MaterialsImagesQuery(get_called_class());
    }


    public function beforeSave($insert): bool
    {
        if (parent::beforeSave($insert)) {
            
            if(!Yii::$app instanceof \yii\console\Application) {
                if (Yii::$app->request->isPost || Yii::$app->request->isPut) {

                    if ($this->validate()) {
                        $this->uploadFile('imageFile', 'image', self::UPLOAD_PATH);
                    } else {
                        foreach ($this->getErrors() as $key => $value) {
                            Yii::debug($key.': '.$value[0]);
                        }
                    }
                }
            }
            return true;
        }
        return false;
    }
    
    public function beforeDelete(): bool
    {
        if (parent::beforeDelete()) {
            if ($this->hasErrors()) {
                return false;
            } else {
                $this->deleteSingleFile('image', self::UPLOAD_PATH);
                return true;
            }
        } else {
            return false;
        }
    }
}
