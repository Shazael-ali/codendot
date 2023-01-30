<?php

return [
    'api/login' => '/api-frontend/default/login',
    // cms
    // 'GET api/categories' => '/api-customer/cms/categories',
    // 'GET api/contents' => '/api-customer/cms/contents',


    // default
    'api/<controller>/<action>' => '/api-frontend/<controller>/<action>',
    'api/<controller>' => '/api-frontend/<controller>/index',
    'api' => '/api-frontend/default/index',


];
