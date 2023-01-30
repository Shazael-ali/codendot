<?php

return [

    // templates
    'Home' => '/frontend/default/index',
    'Profile' => '/frontend/default/profile',
    'Shop' => '/frontend/default/shop',
    'Orders' => '/frontend/default/orders',

    // default
    '<controller>/<action>' => '/frontend/<controller>/<action>',
    '<controller>' => '/frontend/<controller>/index',
    [
        'pattern' => '',
        'route' => '/frontend/default/index',
        'suffix' => '/',
    ],
    '' => '/frontend/default/index',
];
