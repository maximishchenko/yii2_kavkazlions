<?php

declare(strict_types=1);

namespace backend\modules\content\models;

use common\modules\content\models\Events as CommonEvents;
use backend\modules\content\models\query\EventsQuery;
use backend\traits\FileTrait;
use common\models\Sort;
use common\services\EventGeocoder;
use common\services\GeoNamesClient;
use common\models\Status;
use common\modules\content\enums\EventLevels;
use Yii;
use yii\helpers\ArrayHelper;

class Events extends CommonEvents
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
            [['name', 'location', 'age_from', 'age_to', 'level', 'date_start', 'date_end'], 'required'],
            ['level', 'in', 'range' => array_keys(EventLevels::getLevelsArray())],
            ['status', 'in', 'range' => array_keys(Status::getStatusesArray())],
            ['date_end', 'validateDateRange'],
            [['age_from', 'age_to'], 'integer', 'min' => 0],
            ['age_to', 'validateAgeRange'],
            [['sort'], 'default', 'value'=> Sort::DEFAULT_SORT_VALUE->value],
            [['status'], 'default', 'value'=> Status::STATUS_BLOCKED->value],
            [['imageFile'], 'image', 'skipOnEmpty' => true, 'extensions' => 'webp png jpg jpeg'],
        ]);
    }

    public function validateDateRange(string $attribute): void
    {
        if (strtotime((string) $this->date_start) > strtotime((string) $this->date_end)) {
            $this->addError($attribute, Yii::t('app', 'Event Date End Must Be Greater Than Or Equal To Date Start'));
        }
    }

    public function validateAgeRange(string $attribute): void
    {
        if ((int) $this->age_from !== 0 && (int) $this->age_to !== 0 && (int) $this->age_from > (int) $this->age_to) {
            $this->addError($attribute, Yii::t('app', 'Event Age To Must Be Greater Than Or Equal To Age From'));
        }
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'name' => Yii::t('app', 'Event Name'),
            'location' => Yii::t('app', 'Event Location'),
            'age_from' => Yii::t('app', 'Event Age From'),
            'age_to' => Yii::t('app', 'Event Age To'),
            'level' => Yii::t('app', 'Event Level'),
            'date_start' => Yii::t('app', 'Event Date Start'),
            'date_end' => Yii::t('app', 'Event Date End'),
            'imageFile' => Yii::t('app', 'Event Image File'),
            'description' => Yii::t('app', 'Event Description'),
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'name' => Yii::t('app', 'Event Name Hint'),
            'location' => Yii::t('app', 'Event Location Hint'),
            'age_from' => Yii::t('app', 'Event Age From Hint'),
            'age_to' => Yii::t('app', 'Event Age To Hint'),
            'level' => Yii::t('app', 'Event Level Hint'),
            'date_start' => Yii::t('app', 'Event Date Start Hint'),
            'date_end' => Yii::t('app', 'Event Date End Hint'),
            'imageFile' => Yii::t('app', 'Event Image File Hint'),
            'description' => Yii::t('app', 'Event Description Hint'),
        ]);
    }

    public static function find(): EventsQuery
    {
        return new EventsQuery(get_called_class());
    }

    public function afterFind()
    {
        $this->formatDate();
        parent::afterFind();
    }

    public function beforeSave($insert): bool
    {
        if (parent::beforeSave($insert)) {
            if ($insert || $this->cityChanged((string) $this->getOldAttribute('location'))) {
                $this->latitude = null;
                $this->longitude = null;
            }
            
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
            return true;
        }
        return false;
    }
    
    private function cityChanged(string $previousLocation): bool
    {
        return GeoNamesClient::normalize($previousLocation) !== GeoNamesClient::normalize($this->location);
    }

    public function afterSave($insert, $changedAttributes): void
    {
        parent::afterSave($insert, $changedAttributes);
        if (!$insert && (!isset($changedAttributes['location']) || !$this->cityChanged($changedAttributes['location']))) {
            return;
        }

        try {
            $point = Yii::createObject(EventGeocoder::class)->fill((int) $this->id, $this->location);
            foreach ($point ?? [] as $attribute => $value) {
                $this->setAttribute($attribute, $value);
                $this->setOldAttribute($attribute, $value);
            }
        } catch (\Throwable $e) {
            Yii::warning("Events #{$this->id}: " . $e->getMessage(), __METHOD__);
        }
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

    private function saveDateAsTimeStamp()
    {
        if ($this->date_start != null) {
            $this->date_start = strtotime((string) $this->date_start);
        }
        if ($this->date_end != null) {
            $this->date_end = strtotime((string) $this->date_end);
        }
    }

    private function formatDate()
    {
        if ($this->date_start != null) {
            $this->date_start = Yii::$app->formatter->asDate($this->date_start);
        } else {
            $this->date_start = Yii::$app->formatter->asDate($this->date_start);
        }
        if ($this->date_end != null) {
            $this->date_end = Yii::$app->formatter->asDate($this->date_end);
        } else {
            $this->date_end = Yii::$app->formatter->asDate($this->date_end);
        }
    }
}
