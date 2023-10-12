<?php

return [
    'template' => 'member',
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'picture',
                    'label' => 'Picture',
                    'props' => [
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],
            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'hover_picture',
                    'label' => 'Hover Picture',
                    'props' => [
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],
            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'position',
                    'label' => 'Position'                 
                ],
            ],
        ],
        [
            'column' => 'local',
            'fields' => [],
        ],
    ],
];
