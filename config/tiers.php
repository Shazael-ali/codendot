<?php

return [
    'default' => 'codendot',
    'sites' => [
        'frontend' => [
            'type' => 'frontend',
            'path' => '',
            'api' => '/api',
            'view' => '@resources/modules/frontend',
        ],
        'api' => [
            'type' => 'restful',
            'path' => '/api',
            'view' => false,
        ],
        'admin' => [
            'type' => 'backend',
            'path' => '/cnd-admin',
            'api' => '/cnd-admin/api',
            'view' => '@resources/modules/admin',
        ],
        'api-admin' => [
            'type' => 'restful',
            'path' => '/cnd-admin/api',
            'view' => false,
        ],
        'console' => [
            'type' => 'console',
            'path' => false,
            'view' => false,
        ],
    ],
];
