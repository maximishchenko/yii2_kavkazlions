<?php

/** @var frontend\models\Contacts[] $contacts */
/** @var bool $showTitle */

$points = [];
foreach ($contacts as $contact) {
    if (!is_numeric($contact->latitude) || !is_numeric($contact->longitude)
        || abs((float) $contact->latitude) > 90 || abs((float) $contact->longitude) > 180) {
        continue;
    }
    $points[] = [
        'coordinates' => [(float) $contact->longitude, (float) $contact->latitude],
        'name' => $contact->name,
        'contact' => $contact,
    ];
}

echo $this->render('@frontend/views/layouts/includes/_map', [
    'points' => $points,
    'title' => Yii::t('app', 'Training Locations'),
    'showTitle' => $showTitle ?? false,
    'isCalendar' => false,
]);
