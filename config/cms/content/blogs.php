<?php

return [
    'template' => 'blog',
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
                [
                    'type' => 'string',
                    'name' => 'date',
                    'label' => 'Date',
                ],
            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'toggle',
                    'name' => 'featured',
                    'label' => 'Featured',
                    'defaultValue' => [],
                ],
            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'blog_image',
                    'label' => 'Blog Image',
                    'props' => [
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],
            ],
        ],
    ],
];
