<?php

declare(strict_types=1);

namespace common\fixtures;

use yii\test\ActiveFixture;
use backend\modules\content\models\Advantages;

class AdvantagesFixture extends ActiveFixture
{
    public $modelClass = Advantages::class;
    public $dataFile = __DIR__ . '/data/advantages.php';
}