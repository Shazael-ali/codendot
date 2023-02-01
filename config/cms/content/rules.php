<?php

return [
    'linked' => true,
    'attrs' => [
        [
            'column' => '1',
            'fields' => [],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'file',
                    'name' => 'pdf',
                    'label' => 'Pdf File',
                    'defaultValue' => null,
                    'props' => [
                        'accept' => 'application/pdf',
                    ],
                ],
            ],
        ]
    ],
];
