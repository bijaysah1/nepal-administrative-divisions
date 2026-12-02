<?php

return [

    'driver' => env('NEPAL_ADMIN_DRIVER', 'json'),

    'language' => env('NEPAL_ADMIN_LANGUAGE', 'en'),

    'database' => [
        'prefix' => 'nepal_',
    ],

    'api' => [
        'enabled' => true,
        'prefix' => 'api/nepal',
    ],

    'data_path' => storage_path('app/nepal-admin'), 

];
