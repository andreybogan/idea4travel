<?php

use app\services\Auth;
use app\services\Db;
use app\services\Geo;
use app\services\renderer\TemplateRenderer;
use app\services\Request;
use app\services\Currency;

return [
    'components' => [
        'db' => [
            'class' => Db::class
        ],
        'request' => [
            'class' => Request::class
        ],
        'renderer' => [
            'class' => TemplateRenderer::class
        ],
        'auth' => [
            'class' => Auth::class,
            'sessionName' => 'm_sid',
            'userSessionName' => 'm_userId',
            'authKeyName' => 'm_authKey'
        ],
        'geo' => [
            'class' => Geo::class
        ],
        'currency' => [
            'class' => Currency::class
        ],
    ],
    'urlManager' => require __DIR__ . '/../config/urlManager.php',
];
