<?php

// config for RedJasmine/Admin
return [
    'routes' => [
        'prefix' => 'api/admin',
        'middleware' => ['api'],
        'enabled' => true, // 允许禁用自动路由
    ],
];
