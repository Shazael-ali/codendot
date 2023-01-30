<?php

return [
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'tags',
                    'name' => 'tags',
                    'label' => 'Tags',
                    'defaultValue' => [],
                ],
            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'icon',
                    'label' => 'Icon',
                    'props' => [
                        'crop' => true,
                        'aspect-ratio' => '1',
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],
            ],
        ],
    ],
];
