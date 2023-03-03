<?php

return [
    'title' => 'Identity',
    'fields' => [
        [
            'type' => 'image',
            'name' => 'favicon',
            'label' => 'Favion',
            'props' => [
                'accept' => ['image/jpeg', 'image/png'],
            ],
        ],
        [
            'type' => 'image',
            'name' => 'logo',
            'label' => 'Logo',
        ],
        [
            'type' => 'string',
            'name' => 'e-mail',
            'label' => 'E-mail;',
        ],
    ],
];
