<?php

return [

    // templates
    'home' => '/frontend/default/index',
    'contact' => '/frontend/default/contact',
    'services' => '/frontend/default/services',
    'services/<slug:.+>' => '/frontend/default/service',

    // [
    //     'route' => '/frontend/default/service',
    //     'pattern' => 'Ecommerce-services',
    //     'defaults' => ['id' => 'cms.services.contents.ecommerce'],
    // ],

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
