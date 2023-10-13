<?php

use app\components\Bootstrap;
use app\components\inherits\web\Request;
use app\modules\admin\Admin;
use app\modules\api\Api;
use app\modules\frontend\Frontend;
use Twig\Extra\Intl\IntlExtension;
use yii\helpers\ArrayHelper;
use yii\web\UrlManager;

$functions = get_defined_functions(true)['user'];
$funcs = [];
foreach ($functions as $function) {
    $f = new \ReflectionFunction($function);
    $funcs[$f->name] = $f->getClosure();
}

$db = require __DIR__ . '/db.php';
$aliases = require __DIR__ . '/aliases.php';
$params = require __DIR__ . '/params.php';
$rules = ArrayHelper::merge(
    require __DIR__ . '/rules/admin-api.php',
    require __DIR__ . '/rules/admin.php',
    require __DIR__ . '/rules/frontend-api.php',
    require __DIR__ . '/rules/frontend.php',
);

$config = [
    'id' => 'codendot',
    'name' => env('APP_NAME'),
    'version' => env('APP_VERSION'),
    'timeZone' => 'Asia/Beirut',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'app\controllers',
    'defaultRoute' => 'frontend/default/index',
    'language' => 'en',
    'sourceLanguage' => 'en',
    'aliases' => $aliases,
    'bootstrap' => [
        'log',
        [
            'class' => Bootstrap::class,
        ]
    ],
    'modules' => [
        'api-frontend' => [
            'class' => Api::class,
            'tier' => 'frontend',
        ],
        'api-admin' => [
            'class' => Api::class,
            'tier' => 'admin',
        ],
        'frontend' => [
            'class' => Frontend::class,
        ],
        'admin' => [
            'class' => Admin::class,
        ],
    ],
    'components' => [
        'db' => $db,
        'request' => [
            'class' => Request::class,
            'cookieValidationKey' => env('COOKIE_VALIDATION_KEY'),
            'csrfParam' => '_csrf-' . env('APP_ID', 'app'),
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-' . env('APP_ID', 'app'), 'httpOnly' => true],
        ],
        'session' => [
            'name' => '_session-' . env('APP_ID', 'app'),
        ],
        'errorHandler' => [
            'errorAction' => env('ERROR_ACTION', 'site/error'),
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@resources/mail',
            'useFileTransport' => envBool('MAILER_USE_FILE_TRANSPORT'),
            'fileTransportPath' => '@runtime/mail',
            // 'transport' => [
            //     'scheme' => env('SMTP_SCHEMA'),
            //     'host' => env('SMTP_HOST'),
            //     'username' => env('SMTP_USERNAME'),
            //     'password' => env('SMTP_PASSWORD'),
            //     'port' => env('SMTP_PORT'),
            //     #                'options' => ['ssl' => true],
            //     'dsn' => env('SMTP_DNS'),
            //     'encryption' => env('SMTP_ENCRYPTION'),
            // ],
            'messageConfig' => [
                'charset' => 'UTF-8',
                'from' => ['info@hmd.group' => 'Purchaser'],
            ]
        ],
        'urlManager' => [
            'class' => UrlManager::class,
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => $rules,
        ],
        'view' => [
            'class' => 'yii\web\View',
            'renderers' => [
                'twig' => [
                    'class' => 'yii\twig\ViewRenderer',
                    'cachePath' => '@runtime/Twig/cache',
                    'options' => [
                        'auto_reload' => true,
                    ],
                    'globals' => [
                        'html' => ['class' => '\yii\helpers\Html'],
                        'htmlPurifier' => ['class' => '\yii\helpers\HtmlPurifier'],
                        'url' => ['class' => '\yii\helpers\Url'],
                        'json' => ['class' => '\yii\helpers\Json'],
                        'inflector' => ['class' => '\yii\helpers\Inflector'],
                        'markdown' => ['class' => '\yii\helpers\Markdown'],
                        'varDumper' => ['class' => '\yii\helpers\VarDumper'],
                        'file' => ['class' => '\yii\helpers\FileHelper'],
                        'string' => ['class' => '\yii\helpers\StringHelper'],
                        'ip' => ['class' => '\yii\helpers\IpHelper'],
                        'formatConverter' => ['class' => '\yii\helpers\FormatConverter'],
                    ],
                    'functions' => $funcs,
                    'filters' => require_once __DIR__ . DIRECTORY_SEPARATOR . 'twig-filters.php',
                    'uses' => ['yii\bootstrap'],
                    'extensions' => [
                        new IntlExtension(),
                    ],
                ],
            ],
        ],
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@resources/messages',
                    'sourceLanguage' => 'en-US',
                    'fileMap' => [
                        'app' => 'app.php',
                        'app/error' => 'error.php',
                        'app/vue' => 'vue.php',
                    ],
                ],
            ],
        ],
    ],
    'params' => $params,
];

if (inMaintenanceMode()) {
    $config['catchAll'] = ['site/maintenance'];
}

return $config;
