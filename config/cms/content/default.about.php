<?php

return [
    'max' => 1,
    'attrs' => [
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'repeater',
                    'name' => 'repeater',
                    'label' => 'Repeater',
                    'props' => [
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
                            [
                                'type' => 'string',
                                'name' => 'description',
                                'label' => 'Description',
                            ],
                        ]
                    ],
                ],
            ],
        ],
    ],
];
