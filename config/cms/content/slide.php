<?php

return [
    'attrs' => [
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'background_image',
                    'label' => 'Background Image',
                    'props' => [
                        'accept' => ['image/png'],
                    ],
                ],
            ],
        ],


        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'project_image',
                    'label' => 'Project Image',
                    'props' => [
                        'accept' => ['image/png'],
                    ],
                ],
                [
                    'type' => 'radio',
                    'name' => 'depth',
                    'label' => 'Depth',
                    'defaultValue' => 'image-under-bg',
                    'props' => [
                        'list' => [
                            [
                                'label' => 'Image Under Background',
                                'value' => 'image-under-bg',
                            ],
                            [
                                'label' => 'Image Above Background',
                                'value' => 'image-above-bg',
                            ],
                        ],
                        'inline' => true,
                    ]

                ],
            ],
        ],

        [
            'column' => 'local',
            'fields' => [],
        ],
    ],
];
