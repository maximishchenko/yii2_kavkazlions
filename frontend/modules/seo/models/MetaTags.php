<?php

declare(strict_types=1);

namespace frontend\modules\seo\models;

use frontend\modules\seo\models\query\MetaTagsQuery;
use common\modules\seo\models\MetaTags as CommonMetaTags;

class MetaTags extends CommonMetaTags
{
    public static function find(): MetaTagsQuery
    {
        return (new MetaTagsQuery(get_called_class()))->active();
    }

    public static function getPropertiesByCurrentUrl(): self|null
    {
        return self::find()->byCurrentUrl()->one();
    }
}
