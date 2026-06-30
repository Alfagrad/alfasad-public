<?php

return [

    'login' => env('UT_LOGIN', ''),
    'password' => env('UT_PASSWORD', ''),
    'ip' => env('UT_IP', ''),
    'ip2' => env('UT_IP2', ''),
    'ips' => [
        env('UT_IP', ''),
        env('UT_IP2', '')
    ],

    'request_login' => env('UT_REQUEST_LOGIN', ''),
    'request_password' => env('UT_REQUEST_PASSWORD', ''),

    'categories_spares' => ['6c93028a-681c-11ea-a6af-005056a09eb1'],
    'single_power_uuid' => '5536c069-4030-11ef-bca8-000c29350c64',
    'characteristic_yes' => 'Да',
    'yes' => 'Да'

    // 'images_input_path' => public_path('/storage/ut_1c8/common/'),
    // 'images_brands_path' => public_path('/storage/ut_1c8/brand-logo/'),
    // 'images_categories_path' => public_path('/storage/ut_1c8/category-images/'),
    // 'images_items_path' => public_path('/storage/ut_1c8/item-images/'),
    // 'images_guides_path' => public_path('/storage/ut_1c8/item-guides/'),
    // 'images_partners_logos_path' => public_path('/storage/ut_1c8/partner-logo/'),
    // 'images_schemes_path' => public_path('/storage/ut_1c8/scheme-images/'),

];
