<?php

return [
    'cnd-admin/api/login' => '/api-admin/default/login',

    // admin
    'GET cnd-admin/api/admins' => '/api-admin/admin/index',
    'POST cnd-admin/api/admins' => '/api-admin/admin/create',
    'PUT cnd-admin/api/admins/<id:\d+>' => '/api-admin/admin/update',
    'DELETE cnd-admin/api/admins/<id:\d+>' => '/api-admin/admin/delete',

    // customer
    'GET cnd-admin/api/customers' => '/api-admin/customer/index',
    'POST cnd-admin/api/customers' => '/api-admin/customer/create',
    'PUT cnd-admin/api/customers/<id:\d+>' => '/api-admin/customer/update',
    'DELETE cnd-admin/api/customers/<id:\d+>' => '/api-admin/customer/delete',


    // category
    'GET cnd-admin/api/categories' => '/api-admin/category/index',
    'POST cnd-admin/api/categories' => '/api-admin/category/create',
    'PUT cnd-admin/api/categories/<id:\d+>' => '/api-admin/category/update',
    'DELETE cnd-admin/api/categories/<id:\d+>' => '/api-admin/category/delete',

    // content
    'GET cnd-admin/api/contents' => '/api-admin/content/index',
    'POST cnd-admin/api/contents' => '/api-admin/content/create',
    'PUT cnd-admin/api/contents/<id:\d+>' => '/api-admin/content/update',
    'DELETE cnd-admin/api/contents/<id:\d+>' => '/api-admin/content/delete',

    // tag
    'GET cnd-admin/api/tags' => '/api-admin/tag/index',
    'POST cnd-admin/api/tags' => '/api-admin/tag/create',
    'PUT cnd-admin/api/tags/<id:\d+>' => '/api-admin/tag/update',
    'DELETE cnd-admin/api/tags/<id:\d+>' => '/api-admin/tag/delete',

    // media
    'POST cnd-admin/api/media/image' => '/api-admin/media/upload-image',
    'POST cnd-admin/api/media/file' => '/api-admin/media/upload-file',

    // settings
    'GET cnd-admin/api/settings/references' => '/api-admin/setting/references',
    'GET cnd-admin/api/settings' => '/api-admin/system/systems',
    'POST cnd-admin/api/settings/references' => '/api-admin/setting/save-reference',
    'POST cnd-admin/api/settings' => '/api-admin/system/save-systems',

    //SEO
    'GET cnd-admin/api/seo' => '/api-admin/seo/index',
    'POST cnd-admin/api/seo' => '/api-admin/seo/create',
    'PUT cnd-admin/api/seo/<id:\d+>' => '/api-admin/seo/update',
    'DELETE cnd-admin/api/seo/<id:\d+>' => '/api-admin/seo/delete',

    // data
    'GET cnd-admin/api/fetchUrl' => '/api-admin/public/fetch-url',
    'POST cnd-admin/api/uploadImage' => '/api-admin/public/upload-image',

    // keep
    // 'POST cnd-admin/api/keep/uploads' => '/api-admin/keep/upload',

    // default
    'cnd-admin/api/<controller>/<action>' => '/api-admin/<controller>/<action>',
    'cnd-admin/api/<controller>' => '/api-admin/<controller>/index',
    'cnd-admin/api' => '/api-admin/default/index',
];
