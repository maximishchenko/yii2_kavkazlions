<?php

declare(strict_types=1);

namespace frontend\modules\seo\models\query;

use frontend\models\query\BaseModelQuery;

final class MetaTagsQuery extends BaseModelQuery
{
    public function byCurrentUrl(): mixed
    {
        return $this->andWhere(['url' => parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)]);
    }
}
