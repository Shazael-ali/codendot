<?php

return [
    'api/login' => '/api-frontend/default/login',
    // cms
    'GET api/contents/search' => '/api-frontend/cms/search',
    'GET api/contents/<type:.+>/search' => '/api-frontend/cms/search',
    'GET api/contents/<type:.+>/<id:.+>' => '/api-frontend/cms/content',
    'GET api/contents/<type:.+>' => '/api-frontend/cms/contents',

    // default
    'api/<controller>/<action>' => '/api-frontend/<controller>/<action>',
    'api/<controller>' => '/api-frontend/<controller>/index',
    'api' => '/api-frontend/default/index',
];
