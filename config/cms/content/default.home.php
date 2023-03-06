<?php

return [
    'max' => 1,
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'tags',
                    'name' => 'services',
                    'label' => 'Services',
                    'defaultValue' => [],
                ],
            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'services-title',
                    'label' => 'Services Title',
                ],
                [
                    'type' => 'file',
                    'name' => 'logo-video',
                    'label' => 'Logo Video',
                    'props' => [
                        'accept' => ['video/mp4', 'video/webm'],
                    ],
                ],

            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'projects_title',
                    'label' => 'Projects Title',
                ],
                [
                    'type' => 'file',
                    'name' => 'banner_video',
                    'label' => 'Banner Video',
                    'props' => [
                        'accept' => ['video/mp4', 'video/webm'],
                    ],
                ],
            ],
        ],
    ],
];
