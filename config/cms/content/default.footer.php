<?php

return [
    'max' => 1,
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'footer-head-link',
                    'label' => 'Let Me Mise Link',
                ],
            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'footer-head-description',
                    'label' => 'Footer head description',
                ],
            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'file',
                    'name' => 'pdf',
                    'label' => 'Upload your PDF',
                ],
            ],

        ]
    ],

];
