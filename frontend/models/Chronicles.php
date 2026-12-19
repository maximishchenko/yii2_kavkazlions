<?php

declare(strict_types=1);

namespace frontend\models;

use common\modules\content\models\Chronicles as CommonChronicles;
use frontend\components\ImageHtml;
use frontend\models\query\ChroniclesQuery;
use Yii;
use yii\db\Expression;

class Chronicles extends CommonChronicles
{
    public static function find(): ChroniclesQuery | array | null
    {
        return (new ChroniclesQuery(get_called_class()))->active();
    }

    public function getCategory(): \yii\db\ActiveQuery
    {
        return $this->hasOne(ChroniclesCategory::class, ['id' => 'category_id']);
    }

    public function getChroniclesMedia(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ChroniclesMedia::class, ['chronicle_id' => 'id'])
            ->inverseOf('chronicles')
            ->orderBy(['sort' => SORT_ASC]);
    }

    public function getImageUrl(): ?string
    {
        return ImageHtml::versionUrl(self::imageUrl($this->image), $this->updated_at);
    }

    private static function imageUrl(?string $image): ?string
    {
        return $image ? '/' . self::UPLOAD_PATH . $image : null;
    }

    /** @return array<int, array{url: string, alt: string}[]> */
    public static function getArchiveImagesByYear(int $categoryId): array
    {
        $rows = self::find()
            ->select([
                'image',
                'name',
                'updated_at',
                'archive_year' => new Expression('YEAR(FROM_UNIXTIME(published_at))'),
            ])
            ->andWhere(['category_id' => $categoryId])
            ->andWhere(['not', ['published_at' => null]])
            ->orderBy(['published_at' => SORT_DESC, 'id' => SORT_DESC])
            ->createCommand()
            ->query();

        $archives = [];
        $counts = [];
        foreach ($rows as $row) {
            $archiveYear = (int) $row['archive_year'];
            $archives[$archiveYear] ??= [];
            // Считаем записи, включая те, у которых нет фотографии.
            $counts[$archiveYear] ??= 0;
            if ($counts[$archiveYear]++ >= 3) {
                continue;
            }

            if ($url = self::imageUrl($row['image'])) {
                $archives[$archiveYear][] = [
                    'url' => ImageHtml::versionUrl($url, $row['updated_at']),
                    'alt' => $row['name'],
                ];
            }
        }

        return $archives;
    }

    public function getImageWebpUrl(): ?string
    {
        if (!$this->image) {
            return null;
        }

        $webpFile = preg_replace('/\.(png|jpe?g)$/i', '.webp', $this->image);

        if ($webpFile === $this->image) {
            return null;
        }

        return file_exists(Yii::getAlias('@frontend/web/') . self::UPLOAD_PATH . $webpFile)
            ? ImageHtml::versionUrl('/' . self::UPLOAD_PATH . $webpFile, $this->updated_at)
            : null;
    }
}
