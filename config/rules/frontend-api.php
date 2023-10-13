<?php

return [
    'api/login' => '/api-frontend/default/login',
    // cms
    'GET api/contents/search' => '/api-frontend/cms/search',
    'GET api/contents/<type:.+>/search' => '/api-frontend/cms/search',
    'GET api/contents/<type:.+>/<id:.+>' => '/api-frontend/cms/content',
    'GET api/contents/<type:.+>' => '/api-frontend/cms/contents',

    //form 
    'POST api/send-form/' => '/api-frontend/form/form',

    // media
    'POST api/media/image' => '/api-frontend/media/upload-image',
    'POST api/media/file' => '/api-frontend/media/upload-file',

    //custom
    'GET api/blogs/<page:\d+>' => '/api-frontend/cms/blogs',

    // default
    'api/<controller>/<action>' => '/api-frontend/<controller>/<action>',
    'api/<controller>' => '/api-frontend/<controller>/index',
    'api' => '/api-frontend/default/index',
];
