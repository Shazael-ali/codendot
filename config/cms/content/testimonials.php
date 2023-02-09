<?php

return [
    'attrs' => [
        [
            'column' => '2',
            'fields' => [
                [
                    'type' => 'string',
                    'name' => 'clientName',
                    'label' => 'Client Name',

                ],
                [
                    'type' => 'string',
                    'name' => 'clientPosition',
                    'label' => 'Client Position',
                ],
            ],
        ],
        [
            'column' => '3',
            'fields' => [
                [
                    'type' => 'text',
                    'name' => 'testimonial',
                    'label' => 'Testimonial',
                ],
                [
                    'type' => 'image',
                    'name' => 'companyLogo',
                    'label' => 'Company Logo',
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
