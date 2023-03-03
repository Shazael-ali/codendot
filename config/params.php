<?php

return [
    'jwt.key.secret' => '12d54d7cb82fd4f8f64946110e4aeda03da8577d34f9987b3fe9cf7accb5d26b',
    'jwt.expiration.days' => 30,
    'cms' => require __DIR__ . '/cms.php',
    'system' => require __DIR__ . '/system.php',
    'languages' => [
        [
            'value' => 'en',
            'label' => 'English',
        ],
        // [
        //     'value' => 'ar',
        //     'label' => 'Arabic',
        // ],
    ],
    'supportEmail' => 'info@codendot.com',
    'supportName' => 'Codendot',
];
