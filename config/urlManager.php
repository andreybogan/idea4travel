<?php

use app\controllers\AjaxController;
use app\controllers\AuthController;
use app\controllers\ForgetPasswordController;
use app\controllers\OfferController;
use app\controllers\user\UserController;
use app\controllers\RulesController;
use app\controllers\SignupController;
use app\controllers\SiteController;
use app\controllers\SupportController;
use app\controllers\PartnershipController;
use app\controllers\program\ProgramController;
use app\controllers\catalog\CatalogController;
use app\controllers\privacy\PrivacyController;
use app\controllers\program\AjaxProgramPreviewController;

return [
    // ГЛАВНАЯ ==========================================================
    [
        'pattern' => '#^[/]?(?:test)[/]?$#',
        'params' => [
            'controller' => SiteController::class,
            'action' => 'test'
        ]
    ],
    [
        'pattern' => '#^[/]?$#',
        'params' => [
            'controller' => SiteController::class,
            'action' => 'index'
        ]
    ],

    // РЕГИСТРАЦИЯ ==========================================================
    [
        'pattern' => '#^[/]?(?:signup)[/]?$#',
        'params' => [
            'controller' => SignupController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:signup)/([a-z0-9-]+)[/]?$#',
        'params' => [
            'controller' => SignupController::class,
            'action' => 'verification',
            'define' => ['key']
        ]
    ],

    // АВТОРИЗАЦИЯ ==========================================================
    [
        'pattern' => '#^[/]?(?:auth)[/]?$#',
        'params' => [
            'controller' => AuthController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:auth)/(?:auth-signup)[/]?$#',
        'params' => [
            'controller' => AuthController::class,
            'action' => 'auth-signup'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:auth)/(?:logout)[/]?$#',
        'params' => [
            'controller' => AuthController::class,
            'action' => 'logout'
        ]
    ],

    // ВОССТАНОВЛЕНИЕ ПАРОЛЯ ==========================================================
    [
        'pattern' => '#^[/]?(?:forget)[/]?$#',
        'params' => [
            'controller' => ForgetPasswordController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:forget)/([a-z0-9-]+)[/]?$#',
        'params' => [
            'controller' => ForgetPasswordController::class,
            'action' => 'verification',
            'define' => ['key']
        ]
    ],

    // ПРОФИЛЬ ==========================================================
    [
        'pattern' => '#^[/]?(?:user)[/]?$#',
        'params' => [
            'controller' => UserController::class,
            'action' => 'index'
        ]
    ],

    // ПОДДЕРЖКА ==========================================================
    [
        'pattern' => '#^[/]?(?:support)[/]?$#',
        'params' => [
            'controller' => SupportController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:support)/(?:knowledge-base)[/]?$#',
        'params' => [
            'controller' => SupportController::class,
            'action' => 'knowledge-base'
        ]
    ],

    // ОФФЕРТА ==========================================================
    [
        'pattern' => '#^[/]?(?:offer)[/]?$#',
        'params' => [
            'controller' => OfferController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:rules)[/]?$#',
        'params' => [
            'controller' => RulesController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:partnership)[/]?$#',
        'params' => [
            'controller' => PartnershipController::class,
            'action' => 'index'
        ]
    ],

    // КАТАЛОГ ==========================================================
    [
        'pattern' => '#^[/]?(?:catalog)[/]?$#',
        'params' => [
            'controller' => CatalogController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:catalog)(?:[?]([a-z0-9_]+[=][a-z0-9_]+))?$#',
        'params' => [
            'controller' => CatalogController::class,
            'action' => 'index',
        ]
    ],

    // ПРОГРАММА ==========================================================
    [
        'pattern' => '#^[/]?(?:program)[/]?$#',
        'params' => [
            'controller' => ProgramController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:programs)/([0-9]+)[/]?$#',
        'params' => [
            'controller' => ProgramController::class,
            'action' => 'preview',
            'define' => ['id']
        ]
    ],

    // ПОЛИТИКА КОНФИДЕНЦИАЛЬНОСТИ ==========================================================
    [
        'pattern' => '#^[/]?(?:privacy-policy)[/]?$#',
        'params' => [
            'controller' => PrivacyController::class,
            'action' => 'index'
        ]
    ],

    // AJAX ==========================================================
    [
        'pattern' => '#^[/]?(?:ajax)[/]?$#',
        'params' => [
            'controller' => AjaxController::class,
            'action' => 'index'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:ajax)/(?:autocomplete)[/]?$#',
        'params' => [
            'controller' => AjaxController::class,
            'action' => 'autocomplete'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:ajax)/(?:new-password)[/]?$#',
        'params' => [
            'controller' => AjaxController::class,
            'action' => 'new-password'
        ]
    ],
    [
        'pattern' => '#^[/]?(?:ajax)/(?:show-contact-in-preview)[/]?$#',
        'params' => [
            'controller' => AjaxProgramPreviewController::class,
            'action' => 'show-contact-in-preview'
        ]
    ],
];
