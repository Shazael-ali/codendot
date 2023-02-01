<?php

return [
    'linked' => true,
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'date',
                    'name' => 'date',
                    'label' => 'Date',
                    'defaultValue' => null,
                ],
            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'image',
                    'label' => 'Image',
                    'defaultValue' => null,
                    'props' => [
                        'aspect-ratio' => 4 / 3,
                        'crop' => true,
                    ],
                ],
                [
                    'type' => 'image',
                    'name' => 'squareImage',
                    'label' => 'Square Image',
                    'defaultValue' => null,
                    'props' => [
                        'aspect-ratio' => 1,
                        'crop' => true,
                    ],
                ],
            ],
        ]
    ],
];
