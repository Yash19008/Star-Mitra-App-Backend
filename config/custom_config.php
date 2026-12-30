<?php

return [
    'Project' => env('APP_NAME'),
    'css_js_version' => '1.0.3',

    'maxAttempts' => 3,
    'decayMinutes' => 2,

    'api_key' => 'XI0MGx7B48Zz3Dyb9M5qjFpVPNzC3eCPSECcLfWlyz1FF42P7R1DzFMvhyluoHy1',
    'fcm_google_api_push_key' => '',

    'api_success_res' => 200,
    'api_forcefully_logout_res' => 401,
    'api_error_res' => 202,
    'api_post_success_res' => 201,
    'api_too_many_requests' => 429,
    'shipping_charge'=>15,
    'api_pagination'=>20,
    'token_expiration_time_mins' => 30,

    'PUBLIC_PATH' => '',

     /************PERMISION OF ADMIN PENAL MODULE WISE***************/
    //  'admin_module_permission' => [
    //     'dashboard' => [
    //         'index' => ['super_admin','sub_admin'],
    //     ],
    //     'profile' => [
    //         'index' => ['super_admin','sub_admin'],
    //         'update' => ['super_admin','sub_admin'],
    //     ],
    //     'delete' => [
    //         'index' => ['super_admin','sub_admin'],
    //     ],
    //     'status' => [
    //         'index' => ['super_admin','sub_admin'],
    //     ],
    //     'admins' => [
    //         'index' => ['super_admin'],
    //         'list' => ['super_admin'],
    //         'add' => ['super_admin'],
    //         'insert' => ['super_admin'],
    //         'edit' => ['super_admin'],
    //         'update' => ['super_admin'],
    //         'information' => ['super_admin'],
    //     ],
       
    //     'users' => [
    //         'index' => ['super_admin','sub_admin'],
    //         'list' => ['super_admin','sub_admin'],
    //         'add' => ['super_admin','sub_admin'],
    //         'insert' => ['super_admin','sub_admin'],
    //         'edit' => ['super_admin','sub_admin'],
    //         'update' => ['super_admin','sub_admin'],
    //         'information' => ['super_admin','sub_admin'],
    //     ],
    //     'mail-settings' => [
    //         'index' => ['super_admin','sub_admin'],
    //         'list' => ['super_admin','sub_admin'],
    //         'add' => ['super_admin','sub_admin'],
    //         'insert' => ['super_admin','sub_admin'],
    //         'edit' => ['super_admin','sub_admin'],
    //         'update' => ['super_admin','sub_admin'],
    //         'information' => ['super_admin','sub_admin'],
    //     ],
    //     'web-pages' => [
    //         'index' => ['super_admin','sub_admin'],
    //         'list' => ['super_admin','sub_admin'],
    //         'add' => ['super_admin','sub_admin'],
    //         'insert' => ['super_admin','sub_admin'],
    //         'edit' => ['super_admin','sub_admin'],
    //         'update' => ['super_admin','sub_admin'],
    //         'information' => ['super_admin','sub_admin'],
    //     ],
    //     'settings' => [
    //         'index' => ['super_admin','sub_admin'],
    //         'list' => ['super_admin','sub_admin'],
    //         'add' => ['super_admin','sub_admin'],
    //         'insert' => ['super_admin','sub_admin'],
    //         'edit' => ['super_admin','sub_admin'],
    //         'update' => ['super_admin','sub_admin'],
    //         'information' => ['super_admin','sub_admin'],
    //     ],
    //     'categories' => [
    //         'index' => ['super_admin','sub_admin'],
    //         'list' => ['super_admin','sub_admin'],
    //         'add' => ['super_admin','sub_admin'],
    //         'insert' => ['super_admin','sub_admin'],
    //         'edit' => ['super_admin','sub_admin'],
    //         'update' => ['super_admin','sub_admin'],
    //         'information' => ['super_admin','sub_admin'],
    //     ],
       
       
    // ],

 
    /*************************  MEDIA PATHS **************************** */
    'links' => [
        public_path('storage') => storage_path('app/public'),
        public_path('images') => storage_path('app/images'),
        public_path('thumbnail_image') => storage_path('app/thumbnail_image'),
        public_path('thumbnail_image') => storage_path('app/thumbnail_image/thumb'),
    ],

];
