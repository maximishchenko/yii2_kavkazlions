<?php

declare(strict_types=1);

namespace common\modules\content\models;

use common\models\BaseCrudModel;
use Yii;


/**
 * This is the model class for table "{{%chronicles_media}}".
 *
 * @property int $id
 * @property int $chronicle_id
 * @property string $media
 * @property int|null $sort
 * @property string $media_type
 *
 * @property Chronicles $chronicles
 */
abstract class ChroniclesMedia extends BaseCrudModel
{
    const UPLOAD_PATH = 'uploads/chronicles-media/';

    const MEDIA_TYPE_IMAGE = 'image';
    const MEDIA_TYPE_VIDEO = 'video';

    const VIDEO_EXTENSIONS = ['mp4', 'webm', 'avi', 'mov', 'mkv', 'm4v', 'ogv'];

    public static function tableName(): string
    {
        return '{{%chronicles_media}}';
    }

    /**
     * Автоматически определяет тип медиа по имени файла (расширению)
     */
    public static function detectMediaType(?string $fileName): string
    {
        $extension = strtolower(pathinfo((string) $fileName, PATHINFO_EXTENSION));

        return in_array($extension, self::VIDEO_EXTENSIONS, true)
            ? self::MEDIA_TYPE_VIDEO
            : self::MEDIA_TYPE_IMAGE;
    }

    /**
     * В таблице chronicles_media нет служебных полей created_at/updated_at/created_by/updated_by,
     * поэтому поведения из BaseCrudModel отключаем.
     */
    public function behaviors(): array
    {
        return [];
    }

    public function rules(): array
    {
        return [
            [['chronicle_id', 'media', 'media_type'], 'required'],
            [['chronicle_id', 'sort'], 'integer'],
            [['media', 'media_type'], 'string', 'max' => 255],
            [['chronicle_id'], 'exist', 'skipOnError' => true, 'targetClass' => Chronicles::class, 'targetAttribute' => ['chronicle_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'chronicle_id' => Yii::t('app', 'Chronicle ID'),
            'media' => Yii::t('app', 'Media'),
            'sort' => Yii::t('app', 'Sort'),
            'media_type' => Yii::t('app', 'Media Type'),
        ];
    }

    public function attributeHints(): array
    {
        return [
            'id' => Yii::t('app', 'ID Hint'),
            'chronicle_id' => Yii::t('app', 'Chronicle ID Hint'),
            'media' => Yii::t('app', 'Media Hint'),
            'sort' => Yii::t('app', 'Sort Hint'),
            'media_type' => Yii::t('app', 'Media Type Hint'),
        ];
    }
}
