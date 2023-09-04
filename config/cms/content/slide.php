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
            ],
        ],

        [
            'column' => 'local',
            'fields' => [],
        ],
    ],
];
