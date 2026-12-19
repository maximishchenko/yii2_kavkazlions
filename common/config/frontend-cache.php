<?php

use yii\caching\FileCache;

// Shared by frontend and the backend cache clearing action.
return [
    'queryCache' => [
        'class' => FileCache::class,
        'cachePath' => '@frontend/runtime/cache',
    ],
    'fragmentCache' => [
        'class' => FileCache::class,
        'cachePath' => '@frontend/runtime/fragment-cache',
        'keyPrefix' => 'frontend-fragments',
    ],
];
