<?php

return [

    'mail_developer' => env('MAIL_DEVELOPER', ''),

    'min_cart_to_order' => 10,
    'min_price_to_order' => 100,
    'min_price_to_order_delivery' => 400,
    'min_mr_price_to_ceil' => 100,

    'amount' => [
        'max' => 10,
        'mid' => 5,
    ]

];
