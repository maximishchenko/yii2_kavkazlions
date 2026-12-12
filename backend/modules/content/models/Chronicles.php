<?php

declare(strict_types=1);

namespace backend\modules\content\models;

use yii\db\ActiveQuery;
use backend\modules\content\models\query\ChroniclesQuery;
use backend\traits\FileTrait;
use common\models\Sort;
use common\models\Status;
use common\modules\content\models\Chronicles as CommonChronicles;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

class Chronicles extends CommonChronicles
{
    use FileTrait;

    /**
     * Поле для загрузки нескольких изображений
     * 
     * @var mixed $mediaFiles
     */
    public $mediaFiles;
    
    /**
     * Объект изображения логотипа для загрузки.
     *
     * @var mixed | null $imageFile
     */
    public $imageFile = null;

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['name', 'category_id'], 'required'],
            [['name'], 'validateNameUniqueInYear'],
            [['mediaFiles'], 'safe'],
            ['status', 'in', 'range' => array_keys(Status::getStatusesArray())],
            [['sort'], 'default', 'value'=> Sort::DEFAULT_SORT_VALUE->value],
            [['status'], 'default', 'value'=> Status::STATUS_BLOCKED->value],
            [['imageFile'], 'image', 'skipOnEmpty' => true, 'extensions' => 'webp png jpg jpeg', 'maxSize' => 2 * 1024 * 1024],
        ]);
    }

    /**
     * Проверка уникальности названия в пределах года публикации.
     */
    public function validateNameUniqueInYear(string $attribute): void
    {
        if ($this->hasErrors('name') || $this->hasErrors('published_at')) {
            return;
        }

        $query = self::find()->andWhere(['name' => $this->$attribute]);

        if (!empty($this->published_at)) {
            $query->andWhere('YEAR(FROM_UNIXTIME(published_at)) = :year', [':year' => date('Y', (int) $this->published_at)]);
        } else {
            $query->andWhere(['published_at' => null]);
        }

        if (!$this->isNewRecord) {
            $query->andWhere(['!=', 'id', $this->id]);
        }

        if ($query->exists()) {
            $this->addError($attribute, Yii::t('app', 'Chronicle Name Unique In Year'));
        }
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'name' => Yii::t('app', 'Chronicle Name'),
            'category_id' => Yii::t('app', 'Chronicle Category'),
            'description' => Yii::t('app', 'Chronicle Description'),
            'imageFile' => Yii::t('app', 'Chronicle Image'),
            'mediaFiles' => Yii::t('app', 'Chronicle Media Files'),
            'published_at' => Yii::t('app', 'Chronicle Published At'),
            'published_year' => Yii::t('app', 'Published Year'),
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'name' => Yii::t('app', 'Chronicle Name Hint'),
            'category_id' => Yii::t('app', 'Chronicle Category Hint'),
            'description' => Yii::t('app', 'Chronicle Description Hint'),
            'imageFile' => Yii::t('app', 'Chronicle Image Hint'),
            'mediaFiles' => Yii::t('app', 'Chronicle Media Files Hint'),
            'published_at' => Yii::t('app', 'Chronicle Published At Hint'),
        ]);
    }

    public function getChronilesCategoriesItems()
    {
        $categories = ChroniclesCategory::find()->orderBy(['name' => SORT_ASC])->all();
        return ArrayHelper::map($categories,'id','name');
    }

    public function getChroniclesCategory(): ActiveQuery
    {
        return $this->hasOne(ChroniclesCategory::class, ['id' => 'category_id']);
    }

    public function getChroniclesMedia(): ActiveQuery
    {
        return $this->hasMany(ChroniclesMedia::class, ['chronicle_id' => 'id'])->orderBy(['sort' => SORT_ASC]);
    }

    public static function find(): ChroniclesQuery
    {
        return new ChroniclesQuery(get_called_class());
    }


    public function afterFind()
    {
        $this->formatDate();
        parent::afterFind();
    }

    public function beforeSave($insert): bool
    {
        if (parent::beforeSave($insert)) {
            
            if(!Yii::$app instanceof \yii\console\Application) {
                if (Yii::$app->request->isPost || Yii::$app->request->isPut) {

                    if ($this->validate()) {
                        $this->uploadFile('imageFile', 'image', self::UPLOAD_PATH);
                        $this->saveDateAsTimeStamp();
                    } else {
                        foreach ($this->getErrors() as $key => $value) {
                            Yii::debug($key.': '.$value[0]);
                        }
                    }
                }
            }
            if ($this->published_at === null) {
                $this->published_at = $this->created_at;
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
                $this->deleteMultipleFiles('chroniclesMedia', 'media', ChroniclesMedia::UPLOAD_PATH);
                return true;
            }
        } else {
            return false;
        }
    }
    
    public function afterSave($insert, $changedAttributes): void
    {
        $this->setImagesAttribute();
    
        parent::afterSave($insert, $changedAttributes);
    }

    private function setImagesAttribute()
    {
        $this->mediaFiles = UploadedFile::getInstances($this, 'mediaFiles');
        if(isset($this->mediaFiles) && !empty($this->mediaFiles))
        {
            foreach ($this->mediaFiles as $key=>$img) {
                $imageModel = new ChroniclesMedia();
                $imageModel->mediaFile = $img;
                $imageModel->chronicle_id = $this->id;
                $imageModel->sort = $key;
                $imageModel->save();
            }
        }
    }

    private function saveDateAsTimeStamp()
    {
        if ($this->published_at != null) {
            $this->published_at = strtotime($this->published_at);
        } else {
            $this->published_at = $this->created_at;
        }
        Yii::debug("Date: before save " . $this->published_at);
    }

    private function formatDate()
    {
        if ($this->published_at != null) {
            $this->published_at = Yii::$app->formatter->asDate($this->published_at);
        } else {
            $this->published_at = Yii::$app->formatter->asDate($this->created_at);
        }
        Yii::debug("Date: after find " . $this->published_at);
    }
}
