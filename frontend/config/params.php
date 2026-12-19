<?php

return [
    'adminEmail' => 'admin@example.com',
    'fragmentCache' => [
        'enabled' => YII_ENV_PROD,
        'duration' => 300, // Срок хранения HTML в секундах; 0 — без ограничения.
        'version' => '1', // Изменить для инвалидации всех фрагментов.
        'invalidateOnDataChange' => true,
        'fragments' => [
            'header' => ['version' => '1'],
            'footer' => ['version' => '1'],
            'materials' => ['version' => '1'],
            'home/slider' => ['version' => '1'],
            'home/advantages' => ['version' => '1'],
            'home/chronicles' => ['version' => '1'],
            'home/events' => ['version' => '1'],
            'home/contacts' => ['version' => '1'],
            'content/history/index' => ['version' => '1'],
            'content/contacts/index' => ['version' => '1'],
            'content/management/index' => ['version' => '1'],
            'content/management/view' => ['version' => '1'],
            'content/management/leader' => ['version' => '1'],
            'content/documents/index' => ['version' => '1'],
            'content/documents/category' => ['version' => '1'],
            'content/documents/view' => ['version' => '1'],
            'content/chronicles/index' => ['version' => '1'],
            'content/chronicles/view' => ['version' => '1'],
            'content/chronicles/year' => ['version' => '1'],
            'content/chronicles/detail' => ['version' => '1'],
            'content/sponsors/index' => ['version' => '1'],
            'content/sponsors/proposal' => ['version' => '1'],
            'content/sponsors/partners-services' => ['version' => '1'],
            'content/sponsors/partners-services-view' => ['version' => '1'],
            'content/calendar/index' => ['version' => '1'],
            'content/calendar/view' => ['version' => '1'],
        ],
    ],
];
