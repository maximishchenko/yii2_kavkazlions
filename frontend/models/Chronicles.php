<?php

declare(strict_types=1);

namespace frontend\models;

use common\modules\content\models\Chronicles as CommonChronicles;
use frontend\models\query\ChroniclesQuery;
use Yii;
use yii\db\Expression;
use yii\db\Query;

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
        return $this->hasMany(ChroniclesMedia::class, ['chronicle_id' => 'id'])->orderBy(['sort' => SORT_ASC]);
    }

    public function getImageUrl(): ?string
    {
        return self::imageUrl($this->image);
    }

    private static function imageUrl(?string $image): ?string
    {
        return $image ? '/' . self::UPLOAD_PATH . $image : null;
    }

    /** @return array<int, string[]> */
    public static function getArchiveImagesByYear(int $categoryId): array
    {
        $year = 'YEAR(FROM_UNIXTIME(published_at))';
        $ranked = self::find()
            ->select([
                'image',
                'archive_year' => new Expression($year),
                'position_in_year' => new Expression(
                    "ROW_NUMBER() OVER (PARTITION BY $year ORDER BY published_at DESC, id DESC)"
                ),
            ])
            ->andWhere(['category_id' => $categoryId])
            ->andWhere(['not', ['published_at' => null]]);

        $rows = (new Query())
            ->select(['archive_year', 'image'])
            ->from(['ranked' => $ranked])
            ->where(['<=', 'position_in_year', 3])
            ->orderBy(['archive_year' => SORT_DESC, 'position_in_year' => SORT_ASC])
            ->all();

        $archives = [];
        foreach ($rows as $row) {
            $archiveYear = (int) $row['archive_year'];
            $archives[$archiveYear] ??= [];
            if ($url = self::imageUrl($row['image'])) {
                $archives[$archiveYear][] = $url;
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
            ? '/' . self::UPLOAD_PATH . $webpFile
            : null;
    }
}
