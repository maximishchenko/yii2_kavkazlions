<?php

declare(strict_types=1);

namespace frontend\modules\seo\models;

use frontend\modules\seo\models\query\ScriptsQuery;
use common\modules\seo\models\Scripts as CommonScripts;

class Scripts extends CommonScripts
{
    public static function find(): ScriptsQuery | array | null
    {
        return (new ScriptsQuery(get_called_class()))->active();
    }
}
