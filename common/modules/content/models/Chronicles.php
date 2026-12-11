<?php

declare(strict_types=1);

namespace common\modules\content\models;

use common\models\BaseSluggableCrudModel;
use Yii;

/**
 * This is the model class for table "{{%chronicles}}".
 *
 * @property int $id
 * @property string $name
 * @property int $category_id
 * @property string|null $slug
 * @property string|null $image
 * @property int|null $sort
 * @property int|null $status
 * @property string|null $comment
 * @property string|null $description
 * @property int|string|null $published_at
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 */
abstract class Chronicles extends BaseSluggableCrudModel
{
    const UPLOAD_PATH = 'uploads/chronicles/';

    public static function tableName(): string
    {
        return '{{%chronicles}}';
    }

    public function rules(): array
    {
        return [
            [['slug', 'image', 'sort', 'status', 'comment', 'description', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['name', 'category_id'], 'required'],
            [['category_id', 'sort', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['comment', 'description'], 'string'],
            [['published_at'], 'safe'],
            [['name', 'slug', 'image'], 'string', 'max' => 255],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChroniclesCategory::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'category_id' => Yii::t('app', 'Category ID'),
            'slug' => Yii::t('app', 'Slug'),
            'image' => Yii::t('app', 'Image'),
            'sort' => Yii::t('app', 'Sort'),
            'status' => Yii::t('app', 'Status'),
            'comment' => Yii::t('app', 'Comment'),
            'description' => Yii::t('app', 'Description'),
            'published_at' => Yii::t('app', 'Published At'),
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
            'name' => Yii::t('app', 'Name Hint'),
            'category_id' => Yii::t('app', 'Category ID Hint'),
            'slug' => Yii::t('app', 'Slug Hint'),
            'image' => Yii::t('app', 'Image Hint'),
            'sort' => Yii::t('app', 'Sort Hint'),
            'status' => Yii::t('app', 'Status Hint'),
            'comment' => Yii::t('app', 'Comment Hint'),
            'description' => Yii::t('app', 'Description Hint'),
            'published_at' => Yii::t('app', 'Published At Hint'),
            'created_at' => Yii::t('app', 'Created At Hint'),
            'updated_at' => Yii::t('app', 'Updated At Hint'),
            'created_by' => Yii::t('app', 'Created By Hint'),
            'updated_by' => Yii::t('app', 'Updated By Hint'),
        ];
    }
}
