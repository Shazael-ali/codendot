<?php

use Dotenv\Dotenv;

function initApp(string $dir, string $configName)
{
    $dotenv = Dotenv::createImmutable($dir, '.env');
    $dotenv->safeLoad();

    defined('YII_DEBUG') or
        define(
            'YII_DEBUG',
            strtolower(env('YII_DEBUG', 'on')) == 'on'
        );
    defined('YII_ENV') or
        define(
            'YII_ENV',
            env('YII_ENV', 'dev')
        );
    defined('YII_MAINTENANCE') or
        define(
            'YII_MAINTENANCE',
            env('YII_MAINTENANCE', 'off') == 'on'
        );

    require $dir . '/vendor/yiisoft/yii2/Yii.php';
    return require $dir . '/config/' . $configName . '.php';
}

function env(string $name, $defaultValue = null)
{
    return $_ENV[$name] ?? $defaultValue;
}

function envBool(string $name, bool $defaultValue = false){
    $value = env($name, $defaultValue);
    return filter_var( $value, FILTER_VALIDATE_BOOLEAN);
}
