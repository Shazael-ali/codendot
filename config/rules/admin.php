<?php

return [
    'cnd-admin/Login' => '/admin/default/login',
    'cnd-admin/Logout' => '/admin/default/logout',

    // panel
    'cnd-admin/Dashboard' => '/admin/panel/index',
    'cnd-admin/Profile' => '/admin/panel/profile',
    'cnd-admin/Customers' => '/admin/panel/customers',
    'cnd-admin/Administrators' => '/admin/panel/admins',
    'cnd-admin/Contents/<type:.+>' => '/admin/panel/contents',
    'cnd-admin/Settings/' => '/admin/panel/settings',


    // default
    'cnd-admin/<controller>/<action>' => '/admin/<controller>/<action>',
    'cnd-admin/<controller>' => '/admin/<controller>/index',
    [
        'pattern' => 'cnd-admin/',
        'route' => '/admin/default/index',
        'suffix' => '/',
    ],
    'cnd-admin' => '/admin/default/index',

];
