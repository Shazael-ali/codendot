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
                [
                    'type' => 'gallery',
                    'name' => 'companies',
                    'label' => 'Companies',
                    'props' => [
                        'direction' => 'row',
                        'accept' => ['image/png'],
                    ],
                    'defaultValue' => [],
                ],
                [
                    'type' => 'text',
                    'name' => 'banner-title',
                    'label' => 'Banner Title',
                ],
                [
                    'type' => 'text',
                    'name' => 'banner-subtitle',
                    'label' => 'Banner Subtitle',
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
                    'type' => 'string',
                    'name' => 'services-subtitle',
                    'label' => 'Services subtitle',
                ],
                [
                    'type' => 'string',
                    'name' => 'services-description',
                    'label' => 'Services description',
                ],
                [
                    'type' => 'file',
                    'name' => 'logo-video',
                    'label' => 'Logo Video',
                    'props' => [
                        'accept' => ['video/mp4', 'video/webm'],
                    ],
                ],
                [
                    'type' => 'string',
                    'name' => 'finally-link-1',
                    'label' => 'Finally First link',
                ],
                [
                    'type' => 'string',
                    'name' => 'label-1',
                    'label' => 'First Label',
                ],
                [
                    'type' => 'text',
                    'name' => 'countUpSectionText',
                    'label' => 'Count Up Section Text',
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
                [
                    'type' => 'string',
                    'name' => 'finally-link-2',
                    'label' => 'Finally Second link',
                ],
                [
                    'type' => 'string',
                    'name' => 'label-2',
                    'label' => 'Second Label',
                ],
                [
                    'type' => 'string',
                    'name' => 'countUpSectionLink',
                    'label' => 'Count Up Section Link',
                ],
            ],
        ],
    ],
];
