<?php

return [
    'attrs' => [
        [
            'column' => '1',
            'fields' => [
                [
                    'type' => 'radio',
                    'name' => 'type',
                    'label' => 'Type',
                    'defaultValue' => 'rent',
                    'props' => [
                        'list' => [
                            [
                                'value' => 'rent',
                                'label' => 'Rent',
                            ],
                            [
                                'value' => 'sale',
                                'label' => 'Sale',
                            ],
                        ],
                        'inline' => true,
                    ],
                ],
                [
                    'type' => 'tags',
                    'name' => 'tags',
                    'label' => 'Tags',
                    'defaultValue' => [],
                ],
            ],
        ],
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'bedrooms',
                    'label' => 'Bedrooms',
                    'attributes' => [
                        'type' => 'number',
                        'min' => '0',
                    ],
                ],
                [
                    'type' => 'string',
                    'name' => 'baths',
                    'label' => 'Baths',
                    'attributes' => [
                        'type' => 'number',
                        'min' => '0',
                    ],
                ],
                [
                    'type' => 'string',
                    'name' => 'area',
                    'label' => 'area',
                ],
                [
                    'type' => 'string',
                    'name' => 'apartment',
                    'label' => 'Apartment',
                ],
                [
                    'type' => 'string',
                    'name' => 'location',
                    'label' => 'Location',
                ],
            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'gallery',
                    'name' => 'gallery',
                    'label' => 'Gallery',
                    'props' => [
                        'direction' => 'row',
                        'crop' => true,
                        'aspect-ratio' => 4 / 3,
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
