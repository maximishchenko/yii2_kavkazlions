<?php

declare(strict_types=1);

namespace frontend\components;

use yii\caching\Dependency;
use yii\db\Query;

/** Uses the same table version convention as BaseModelQuery, without its cache. */
final class ContentDependency extends Dependency
{
    /** @var class-string<\yii\db\ActiveRecord> */
    public $modelClass;

    protected function generateDependencyData($cache)
    {
        $model = $this->modelClass;
        $db = $model::getDb();
        $query = (new Query())->from($model::tableName());

        if ($model::getTableSchema()->getColumn('updated_at') !== null) {
            return $query->select(['max_updated' => 'MAX(updated_at)', 'total' => 'COUNT(*)'])
                ->createCommand($db)->noCache()->queryOne();
        }

        // Media tables can lack timestamps: additions, edits and deletions all matter.
        $rows = $query->orderBy(array_fill_keys($model::primaryKey(), SORT_ASC))
            ->createCommand($db)->noCache()->queryAll();
        return hash('sha256', serialize($rows));
    }
}
