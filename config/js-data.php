<?php

use app\enums\SettingType;
use app\models\Setting;
use yii\helpers\Url;

return function (array $tier) {
    $admin = [];
    if ($tier['id'] === "admin") {
        $admin['cms'] = require __DIR__ . '/cms.php';
        $admin['system'] = require __DIR__ . '/system.php';
        $admin['systemSettings'] = Setting::all(SettingType::SYSTEM);
    }
    return [
        'id' => $tier['id'],
        'name' => app()->name,
        'tier' => $tier['type'],
        'env' => envName(),
        'language' => language(),
        'languages' => languages(),
        'user' => app()->has('user') ? identity() : null,
        'token' => app()->has('user') ? session()->get('token') : null,
        'isGuest' => isGuest(),
        'isAuth' => isAuth(),
        'url' => [
            'self' =>  Url::base(true) . $tier['path'],
            'api' =>  Url::base(true) . $tier['api'],
            'base' => [
                'absolute' => Url::base(true),
                'relative' => Url::base(),
            ],
        ],
        'languages' => languages(),
        'translations' => [],
        'permissions' => [],
        'isMobile' => isMobile(),
        'isDesktop' => isDesktop(),
        'isTablet' => isTablet(),
        ...$admin,
    ];
};
