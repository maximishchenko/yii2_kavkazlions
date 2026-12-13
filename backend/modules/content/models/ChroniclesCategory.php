<?php

declare(strict_types=1);

namespace backend\modules\content\models;

use common\modules\content\models\ChroniclesCategory as CommonChroniclesCategory;
use backend\modules\content\models\query\ChroniclesCategoryQuery;
use backend\traits\FileTrait;
use common\models\Sort;
use common\models\Status;
use Yii;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

class ChroniclesCategory extends CommonChroniclesCategory
{
    use FileTrait;
    
    /**
     * Объект изображения parallax для загрузки.
     *
     * @var mixed | null $parallaxImageFile
     */
    public $parallaxImageFile = null;
    
    /**
     * Объект изображения логотипа для загрузки.
     *
     * @var mixed | null $imageFile
     */
    public $imageFile = null;
    
    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['name'], 'required'],
            [['name'], 'unique'],
            ['status', 'in', 'range' => array_keys(Status::getStatusesArray())],
            [['sort'], 'default', 'value'=> Sort::DEFAULT_SORT_VALUE->value],
            [['status'], 'default', 'value'=> Status::STATUS_BLOCKED->value],
            [['imageFile'], 'image', 'skipOnEmpty' => true, 'extensions' => 'webp png jpg jpeg', 'maxSize' => 2 * 1024 * 1024],
            [['parallaxImageFile'], 'image', 'skipOnEmpty' => true, 'extensions' => 'webp png jpg jpeg', 'maxSize' => 2 * 1024 * 1024],
        ]);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'name' => Yii::t('app', 'Chronicle Category Name'),
            'description' => Yii::t('app', 'Chronicle Category Description'),
            'imageFile' => Yii::t('app', 'Chronicle Category Image'),
            'parallaxImageFile' => Yii::t('app', 'Chronicle Category Parallax Image'),
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'name' => Yii::t('app', 'Chronicle Category Name Hint'),
            'description' => Yii::t('app', 'Chronicle Category Description Hint'),
            'imageFile' => Yii::t('app', 'Chronicle Category Image Hint'),
            'parallaxImageFile' => Yii::t('app', 'Chronicle Category Parallax Image Hint'),
        ]);
    }

    public function getChronicles(): ActiveQuery
    {
        return $this->hasMany(Chronicles::class, ['category_id' => 'id']);
    }

    public static function find(): ChroniclesCategoryQuery
    {
        return new ChroniclesCategoryQuery(get_called_class());
    }

    public function beforeSave($insert): bool
    {
        if (parent::beforeSave($insert)) {
            
            if(!Yii::$app instanceof \yii\console\Application) {
                if (Yii::$app->request->isPost || Yii::$app->request->isPut) {

                    if ($this->validate()) {
                        $this->uploadFile('imageFile', 'image', self::UPLOAD_PATH);
                        $this->uploadFile('parallaxImageFile', 'parallax_image', self::UPLOAD_PATH);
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
                $this->deleteSingleFile('parallax_image', self::UPLOAD_PATH);
                return true;
            }
        } else {
            return false;
        }
    }

}
