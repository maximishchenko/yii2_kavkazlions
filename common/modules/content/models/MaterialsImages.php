<?php

declare(strict_types=1);

namespace common\modules\content\models;

use common\models\BaseCrudModel;
use Yii;

/**
 * This is the model class for table "{{%materials_images}}".
 *
 * @property int $id
 * @property string $name
 * @property string $image
 * @property string|null $comment
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 */
abstract class MaterialsImages extends BaseCrudModel
{
    const UPLOAD_PATH = 'uploads/materials-images/';

    public static function tableName(): string
    {
        return '{{%materials_images}}';
    }

    public function rules(): array
    {
        return [
            [['comment', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['name'], 'required'],
            [['created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['name', 'image'], 'string', 'max' => 255],
            [['comment'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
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
            'created_at' => Yii::t('app', 'Created At Hint'),
            'updated_at' => Yii::t('app', 'Updated At Hint'),
            'created_by' => Yii::t('app', 'Created By Hint'),
            'updated_by' => Yii::t('app', 'Updated By Hint'),
        ];
    }
}
