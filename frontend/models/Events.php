<?php

declare(strict_types=1);

namespace frontend\models;

use common\modules\content\models\Events as CommonEvents;
use frontend\models\query\EventsQuery;
use Yii;

class Events extends CommonEvents
{
    public static function find(): EventsQuery
    {
        return (new EventsQuery(get_called_class()))->active();
    }

    public function getAgeRangeText(): string
    {
        $from = (int) $this->age_from;
        $to = (int) $this->age_to;
        if ($from === 0 && $to === 0) {
            return Yii::t('app', 'Event Age No Limit');
        }
        if ($from === 0) {
            return Yii::t('app', 'Event Age Up To {to}', ['to' => $to]);
        }
        if ($to === 0) {
            return Yii::t('app', 'Event Age From Limit {from}', ['from' => $from]);
        }
        if ($from === $to) {
            return (string) $from;
        }
        return $from . ' - ' . $to;
    }
}
