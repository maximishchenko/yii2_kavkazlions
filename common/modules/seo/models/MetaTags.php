<?php

declare(strict_types=1);

namespace common\modules\seo\models;

use common\models\BaseCrudModel;
use Yii;

/**
 * This is the model class for table "{{%meta_tags}}".
 *
 * @property int $id
 * @property string|null $url
 * @property string|null $meta_title
 * @property string|null $meta_keywords
 * @property string|null $meta_description
 * @property string|null $og_title
 * @property string|null $og_description
 * @property string|null $og_image
 * @property string|null $og_url
 * @property string|null $og_sitename
 * @property string|null $og_type
 * @property int|null $sort
 * @property int|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 */
abstract class MetaTags extends BaseCrudModel
{
    public static function tableName(): string
    {
        return '{{%meta_tags}}';
    }

    public function rules(): array
    {
        return [
            [['url', 'meta_title', 'meta_keywords', 'meta_description', 'og_title', 'og_description', 'og_image', 'og_url', 'og_sitename', 'og_type', 'sort', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['meta_description', 'og_description'], 'string'],
            [['sort', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['url', 'meta_title', 'meta_keywords', 'og_title', 'og_image', 'og_url', 'og_sitename', 'og_type'], 'string', 'max' => 255],
            [['url'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'sort' => Yii::t('app', 'Sort'),
            'status' => Yii::t('app', 'Status'),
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
            'sort' => Yii::t('app', 'Sort Hint'),
            'status' => Yii::t('app', 'Status Hint'),
            'created_at' => Yii::t('app', 'Created At Hint'),
            'updated_at' => Yii::t('app', 'Updated At Hint'),
            'created_by' => Yii::t('app', 'Created By Hint'),
            'updated_by' => Yii::t('app', 'Updated By Hint'),
        ];
    }

}
