<?php

return [
    'max' => 1,
    'attrs' => [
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
                    'name' => 'whyUs',
                    'label' => 'Why Us',
                ],
            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'wideImage',
                    'label' => 'Wide Image',
                    'props' => [
                        'direction' => 'row',
                        'accept' => ['image/jpg', 'image/jpeg'],
                    ],
                    'defaultValue' => [],
                ],
            ],
        ],
    ],
];
