<?php

declare(strict_types=1);

namespace frontend\models\query;

use Yii;
use yii\caching\DummyCache;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Connection;
use yii\db\Query;
use common\models\Status;

abstract class BaseModelQuery extends ActiveQuery
{
    public const CACHE_DURATION = 3600;

    public function active()
    {
        return $this->andWhere(['status' => Status::STATUS_ACTIVE->value]);
    }

    public function all($db = null)
    {
        if ($this->asArray || !$this->isCacheable()) {
            return parent::all($db);
        }

        $rows = Yii::$app->cache->getOrSet(
            $this->getCacheKey($db, __FUNCTION__),
            fn () => (clone $this)->asArray()->all($db),
            self::CACHE_DURATION
        );

        return $this->populate($rows);
    }

    public function one($db = null)
    {
        if ($this->asArray || !$this->isCacheable()) {
            return parent::one($db);
        }

        $row = Yii::$app->cache->getOrSet(
            $this->getCacheKey($db, __FUNCTION__),
            fn () => (clone $this)->asArray()->one($db),
            self::CACHE_DURATION
        );

        if ($row !== false && $row !== null) {
            $models = $this->populate([$row]);
            return reset($models) ?: null;
        }

        return null;
    }

    private function isCacheable(): bool
    {
        /** @var class-string<ActiveRecord> $modelClass */
        $modelClass = $this->modelClass;

        return !Yii::$app->cache instanceof DummyCache
            && $modelClass::getTableSchema()->getColumn('updated_at') !== null;
    }

    private function getCacheKey(?Connection $db, string $method): array
    {
        /** @var class-string<ActiveRecord> $modelClass */
        $modelClass = $this->modelClass;
        $table = $modelClass::tableName();
        $db = $db ?: $modelClass::getDb();

        $version = (new Query())
            ->select(['max_updated' => 'MAX(updated_at)', 'total' => 'COUNT(*)'])
            ->from($table)
            ->createCommand($db)
            ->noCache()
            ->queryOne();

        return [
            'frontend-ar',
            $table,
            ($version['max_updated'] ?? 0) . ':' . ($version['total'] ?? 0),
            $method,
            $this->createCommand($db)->getRawSql(),
        ];
    }
}
