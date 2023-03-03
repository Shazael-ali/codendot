<?php

return [

    // templates
    'home' => '/frontend/default/index',
    'contact' => '/frontend/default/contact',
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
