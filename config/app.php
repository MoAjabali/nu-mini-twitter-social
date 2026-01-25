<?php
use App\Core\Path;

return [
    'name' => 'Mini Twitter',
    'debug' => true,
    'charset' => 'UTF-8',
    'paths' => [
        'views' => Path::views(),
    ],
    
    'app_name' => 'Mini Twitter',
    'app_url' => 'http://localhost/public/',

    // إعدادات JWT
    'jwt_secret' => 'Your JWT Here',
    'jwt_exp' => 3600 
];
