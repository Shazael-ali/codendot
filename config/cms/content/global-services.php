<?php

return [
    'template' => 'service',
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'tags',
                    'name' => 'features',
                    'label' => 'Features',
                    'defaultValue' => [],
                ],
            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'title',
                    'label' => 'Title',
                ],
                [
                    'type' => 'text',
                    'name' => 'description',
                    'label' => 'Description',
                ],  [
                    'type' => 'image',
                    'name' => 'icon',
                    'label' => 'Icon',
                    'props' => [
                        'accept' => ['image/jpg', 'image/jpeg', 'image/png'],
                    ]
                ],
            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'gallery',
                    'name' => 'technologies',
                    'label' => 'Technologies',
                    'props' => [
                        'accept' => ['image/jpg', 'image/jpeg', 'image/png'],
                        'direction' => 'row',
                    ],
                    'defaultValue' => [],
                ],
                [
                    'type' => 'string',
                    'name' => 'key',
                    'label' => 'Key'
                ]
            ],
        ],
    ],
];
