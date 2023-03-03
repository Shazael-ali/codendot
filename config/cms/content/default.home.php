<?php

return [
    'max' => 1,
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'sting',
                    'name' => 'services-title',
                    'label' => 'Services Title',
                ],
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
                    'type' => 'file',
                    'name' => 'logo-video',
                    'label' => 'Logo Video',
                    'props' => [
                        'accept' => ['video/mp4', 'video/webm'],
                    ],
                ],
            ],
        ],
    ],
];
