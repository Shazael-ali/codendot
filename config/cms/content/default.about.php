<?php

return [
    'max' => 1,
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'pageTitle',
                    'label' => 'Page Title',
                ],  [
                    'type' => 'string',
                    'name' => 'subTitle',
                    'label' => 'Sub Tilte',
                ],
                [
                    'type' => 'image',
                    'name' => 'sideImageOne',
                    'label' => 'Side Image 1',
                    'props' => [
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],

            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'sectionOneTitle',
                    'label' => 'Section One Title',
                ],  [
                    'type' => 'text',
                    'name' => 'sectionOneText',
                    'label' => 'Section One Text',
                ],
                [
                    'type' => 'string',
                    'name' => 'sectionTwoTitle',
                    'label' => 'Section Two Title',
                ],  [
                    'type' => 'text',
                    'name' => 'sectionTwoText',
                    'label' => 'Section Two Text',
                ],

            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'sideImageTwo',
                    'label' => 'Side Image 2',
                    'props' => [
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],
                [
                    'type' => 'string',
                    'name' => 'sectionThreeTitle',
                    'label' => 'Section Three Title',
                ],
                [
                    'type' => 'text',
                    'name' => 'sectionThreeText',
                    'label' => 'Section Three Text',
                ],
                [
                    'type' => 'string',
                    'name' => 'lastSectionTitle',
                    'label' => 'Last Section Title',
                ]
            ],
        ],
    ],

];
