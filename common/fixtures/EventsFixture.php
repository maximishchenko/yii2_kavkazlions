<?php

declare(strict_types=1);

namespace common\fixtures;

use yii\test\ActiveFixture;
use backend\modules\content\models\Events;

class EventsFixture extends ActiveFixture
{
    public $modelClass = Events::class;
    public $dataFile = __DIR__ . '/data/events.php';
}