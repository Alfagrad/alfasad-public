<?php

return [
    'key' => env('UNISENDER_API_KEY', ''),
    'url' => 'https://api.unisender.com/ru/api/',

    'overwrite' => 2,
    'double_optin' => 3,

    'lists' => [
        'news' => 5,
        'new_items' => 6,
        'xls_weekly' => 7
    ],

    'headers' => [
        'Accept' => '*/*',
        'format' => 'json',
    ]
];
