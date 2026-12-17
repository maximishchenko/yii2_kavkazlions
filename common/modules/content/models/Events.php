<?php

declare(strict_types=1);

namespace common\modules\content\models;

use common\models\BaseSluggableCrudModel;
use Yii;

/**
 * This is the model class for table "{{%events}}".
 *
 * @property int $id
 * @property string $name
 * @property string $location
 * @property string|null $latitude
 * @property string|null $longitude
 * @property int $age_from
 * @property int $age_to
 * @property string|null $level
 * @property int $date_start
 * @property int $date_end
 * @property string|null $image
 * @property string|null $slug
 * @property int|null $sort
 * @property int|null $status
 * @property string|null $description
 * @property string|null $comment
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 */
abstract class Events extends BaseSluggableCrudModel
{
    const UPLOAD_PATH = 'uploads/events/';

    public static function tableName(): string
    {
        return '{{%events}}';
    }

    public function rules(): array
    {
        return [
            [['level', 'image', 'slug', 'sort', 'status', 'comment', 'description', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['name', 'location', 'age_from', 'age_to', 'date_start', 'date_end'], 'required'],
            [['age_from', 'age_to', 'sort', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['comment'], 'string'],
            [['name', 'location', 'level', 'image', 'slug'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'image' => Yii::t('app', 'Image'),
            'slug' => Yii::t('app', 'Slug'),
            'sort' => Yii::t('app', 'Sort'),
            'status' => Yii::t('app', 'Status'),
            'comment' => Yii::t('app', 'Comment'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function attributeHints(): array
    {
        return [
            'id' => Yii::t('app', 'ID Hint'),
            'image' => Yii::t('app', 'Image Hint'),
            'slug' => Yii::t('app', 'Slug Hint'),
            'sort' => Yii::t('app', 'Sort Hint'),
            'status' => Yii::t('app', 'Status Hint'),
            'comment' => Yii::t('app', 'Comment Hint'),
            'created_at' => Yii::t('app', 'Created At Hint'),
            'updated_at' => Yii::t('app', 'Updated At Hint'),
            'created_by' => Yii::t('app', 'Created By Hint'),
            'updated_by' => Yii::t('app', 'Updated By Hint'),
        ];
    }

    public function getAgeRangeText(): string
    {
        $from = (int) $this->age_from;
        $to = (int) $this->age_to;
        if ($from === 0 && $to === 0) {
            return Yii::t('app', 'Event Age No Limit');
        }
        if ($from === 0) {
            return Yii::t('app', 'Event Age Up To {to}', ['to' => $to]);
        }
        if ($to === 0) {
            return Yii::t('app', 'Event Age From Limit {from}', ['from' => $from]);
        }
        if ($from === $to) {
            return (string) $from;
        }
        return $from . ' - ' . $to;
    }

    public function getEventPeriodRange(): string
    {
        if ($this->date_start === $this->date_end) {
            return (string) $this->date_start;
        }
        return $this->date_start . ' - ' . $this->date_end;
    }
}
