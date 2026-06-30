<?php

return [

    'version' => 123918,

    'roles' => [
        'buyer' => 100,
        'seller' => 200,
        'sto' => 300,
        'admin' => 777,
    ],

    'delivery' => [
        'no' => 0,
        'yes' => 1
    ],

    'state' => [
        'new' => 0,
        'used' => 1
    ],

    'orders' => [
        'created' => 0, // Только что созданая
        'viewed' => 10, // Просмотренна seller
        'has_price' => 20, // Установлена цена
        'approved_price' => 30, // Ценя принята
        'viewed_approved_price' => 40, // Просмотрена принятая цена ???
        'archived' => 50

    ],

    'repair' => [
        'inWork' => 1, // В работе
        'ready' => 2, // Готов
        'issued' => 3, // Выдан
        'return' => 4, // Возврат
        'change' => 5, // Замена
    ],

    'emailTo' => [
        'manager' => 1, // В работе
        'head' => 2,
        'claim' => 3,
        'discount' => 4,

    ],





    // Архив
    // Пути


];
