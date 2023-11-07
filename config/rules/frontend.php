<?php

return [

    // templates
    'home' => '/frontend/default/index',
    'about' => '/frontend/default/about',
    'blogs' => '/frontend/default/blogs',
    'contact' => '/frontend/default/contact',
    'chat' => '/frontend/default/chat',
    // 'team' => '/frontend/default/team',
    'careers' => '/frontend/default/careers',
    'services' => '/frontend/default/services',
    '<type:.+>/<slug:.+>' => '/frontend/default/content',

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
