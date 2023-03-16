<?php

return [
    'template' => 'project',
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'logo',
                    'label' => 'Logo',
                    'props' => [
                        // 'crop' => true,
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],
                [
                    'type' => 'tags',
                    'name' => 'tags',
                    'label' => 'Tags',
                    'defaultValue' => [],
                ],
                [
                    'type' => 'tags',
                    'name' => 'features',
                    'label' => 'Features',
                    'defaultValue' => [],
                ],

            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'description',
                    'label' => 'Description',

                ],
                [
                    'type' => 'radio',
                    'name' => 'direction',
                    'label' => 'Direction',
                    'defaultValue' => 'bottom-right',
                    'props' => [
                        'list' => [
                            [
                                'label' => 'Bottom Right',
                                'value' => 'bottom-right',
                            ],
                            [
                                'label' => 'Bottom Left',
                                'value' => 'bottom-left',
                            ],
                        ],
                        'inline' => true,
                    ]

                ],
                [
                    'type' => 'string',
                    'name' => 'accentColor',
                    'label' => 'Accent Color',
                ],

                [
                    'type' => 'string',
                    'name' => 'firstSectionTitle',
                    'label' => 'First Section Title',
                ],
                [
                    'type' => 'text',
                    'name' => 'firstSectionText',
                    'label' => 'First Section Text',
                ],
            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'image',
                    'name' => 'backgroundImage',
                    'label' => 'Background Image',
                    'props' => [
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],
                [
                    'type' => 'image',
                    'name' => 'bannerImage',
                    'label' => 'Banner Image',
                    'props' => [
                        'accept' => ['image/jpeg', 'image/png'],
                    ],
                ],
                [
                    'type' => 'image',
                    'name' => 'firstSectionImage',
                    'label' => 'First Section Image',
                    'props' => [
                        'accept' => ['image/jpeg', 'image/png'],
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
