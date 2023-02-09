<?php

use app\components\Cms;
use app\components\System;
use app\components\TmpTransfer;

$db = require __DIR__ . '/db.php';
$aliases = require __DIR__ . '/aliases.php';
$params = require __DIR__ . '/params.php';

$config = [
    'id' => 'console-' . env('APP_ID'),
    'name' => env('APP_NAME'),
    'version' => env('APP_VERSION'),
    'timeZone' => 'Asia/Beirut',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'app\commands',
    'aliases' => $aliases,
    'bootstrap' => ['log'],
    'components' => [
        'db' => $db,
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'queue' => [
            'class' => \yii\queue\db\Queue::class,
            'db' => 'db',
            'tableName' => '{{%queue}}',
            'channel' => 'default',
            'mutex' => \yii\mutex\MysqlMutex::class,
            'as log' => \yii\queue\LogBehavior::class,
        ],
        'cms' => [
            'class' => Cms::class,
        ],
        'system' => [
            'class' => System::class,
        ],
    ],
    'controllerMap' => [
        // 'fixture' => [
        //     'class' => 'yii\faker\FixtureController',
        // ],
        'migrate' => [
            'class' => 'yii\console\controllers\MigrateController',
            'migrationPath' => null,
            'templateFile' => '@app/generators/migration.php',
            'migrationNamespaces' => [
                'app\migrations',
                'yii\queue\db\migrations',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'generators' => [
            'model' => [
                'class' => 'yii\gii\generators\model\Generator',
                'templates' => [
                    'jawdat_model' => '@app/generators/model',
                ],
            ],
        ],
    ];
}

return $config;
