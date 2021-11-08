<?php

use \yii\web\Request;

$baseUrl = str_replace('/frontend/web', '', (new Request)->getBaseUrl());

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'codendot-frontend',
    'name' => 'Codendot',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log', 'frontend\components\SeoBootstrap'/*, 'assetsAutoCompress',*/],
    'controllerNamespace' => 'frontend\controllers',
    'defaultRoute' => 'site/index',
    'modules' => [
        'system' => [
            'class' => 'cnd\core\modules\system\Module',
        ],
        'cms' => [
            'class' => 'cnd\cms\Module',
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
            'baseUrl' => $baseUrl,
            'enableCsrfValidation' => !(YII_ENV_DEV || YII_ENV_TEST),
        ],
        'urlManager' => [
            'class' => 'yii\web\UrlManager',
            'baseUrl' => $baseUrl,
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => include_once(__DIR__ . DIRECTORY_SEPARATOR . 'rules.php'),
        ],
        'assetManager' => [
            'appendTimestamp' => YII_ENV_DEV || YII_ENV_TEST || YII_DEBUG,
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-codendot-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'codendot-frontend',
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
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'permission' => [
            'class' => 'cnd\core\components\PermissionDummy',
        ],
        'setting' => [
            'class' => 'cnd\core\components\Setting',
            'definitions' => [
                'app' => [
                    'allowPermission' => [
                        'value' => false,
                    ],
                    'language' => [
                        'value' => 'en',
                        'action' => function ($value) {
                            if (\Yii::$app->request->get('_language')) {
                                $value = \Yii::$app->request->get('_language');
                                \Yii::$app->session->set('_language', $value);
                            } elseif (\Yii::$app->request->post('_language')) {
                                $value = \Yii::$app->request->post('_language');
                                \Yii::$app->session->set('_language', $value);
                            } elseif (\Yii::$app->session->has('_language')) {
                                $value = \Yii::$app->session->get('_language');
                            }
                            \Yii::$app->language = $value;
                        },
                    ],
                ],
            ],
        ],
        'jsonld' => [
            'class' => 'common\components\JsonLd',
        ],
        /*'assetsAutoCompress' =>
        [
            'class' => '\iisns\assets\AssetsCompressComponent',
            'enabled'           => true,
            'jsCompress'        => true,
            'cssFileCompile'    => true,
            'jsFileCompile'     => true,
        ],*/
    ],
    'params' => $params,
];
