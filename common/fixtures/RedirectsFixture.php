<?php

declare(strict_types=1);

namespace common\fixtures;

use backend\modules\seo\models\Redirects;
use yii\test\ActiveFixture;

class RedirectsFixture extends ActiveFixture
{
    public $modelClass = Redirects::class;
    public $dataFile = __DIR__ . '/data/redirects.php';
}
