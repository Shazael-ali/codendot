<?php

return [

    // templates
    'home' => '/frontend/default/index',
    'contact' => '/frontend/default/contact',
    'services' => '/frontend/default/services',
    'careers' => '/frontend/default/careers',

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
