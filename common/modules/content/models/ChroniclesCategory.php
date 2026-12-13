<?php

declare(strict_types=1);

namespace common\modules\content\models;

use common\models\BaseSluggableCrudModel;
use Yii;

/**
 * This is the model class for table "{{%chronicles_category}}".
 *
 * @property int $id
 * @property string $name
 * @property string|null $image
 * @property string|null $parallax_image
 * @property string|null $parallax_text
 * @property string|null $slug
 * @property int|null $sort
 * @property int|null $status
 * @property string|null $comment
 * @property string|null $description
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 */
abstract class ChroniclesCategory extends BaseSluggableCrudModel
{
    const UPLOAD_PATH = 'uploads/chronicles-category/';

    public static function tableName(): string
    {
        return '{{%chronicles_category}}';
    }

    public function rules(): array
    {
        return [
            [['image', 'slug', 'sort', 'status', 'comment', 'description', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['name'], 'required'],
            [['sort', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['comment', 'description', 'parallax_text'], 'string'],
            [['name', 'image', 'parallax_image', 'slug'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'image' => Yii::t('app', 'Image'),
            'parallax_image' => Yii::t('app', 'Image'),
            'parallax_text' => Yii::t('app', 'Parallax Text'),
            'slug' => Yii::t('app', 'Slug'),
            'sort' => Yii::t('app', 'Sort'),
            'status' => Yii::t('app', 'Status'),
            'comment' => Yii::t('app', 'Comment'),
            'description' => Yii::t('app', 'Description'),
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
            'image' => Yii::t('app', 'Image Hint'),
            'parallax_image' => Yii::t('app', 'Parallax Image Hint'),
            'parallax_text' => Yii::t('app', 'Parallax Text Hint'),
            'slug' => Yii::t('app', 'Slug Hint'),
            'sort' => Yii::t('app', 'Sort Hint'),
            'status' => Yii::t('app', 'Status Hint'),
            'comment' => Yii::t('app', 'Comment Hint'),
            'description' => Yii::t('app', 'Description Hint'),
            'created_at' => Yii::t('app', 'Created At Hint'),
            'updated_at' => Yii::t('app', 'Updated At Hint'),
            'created_by' => Yii::t('app', 'Created By Hint'),
            'updated_by' => Yii::t('app', 'Updated By Hint'),
        ];
    }
}
