<?php

namespace Database\Seeders;

use App\Models\Price;
use Illuminate\Database\Seeder;

class PricesTableSeeder extends Seeder
{
    /**
     * Auto generated seed file.
     */
    public function run()
    {
        Price::insert([
            ['slug' => 'price_rub', 'ut_slug' => 'price_rub', 'name' => 'Оптовая цена(BYN)'],
            ['slug' => 'price_usd', 'ut_slug' => 'price', 'name' => 'Оптовая цена(USD)'],
            ['slug' => 'price_mr_rub', 'ut_slug' => 'price_mr_rub', 'name' => 'Минимальная розничная цена(BYN)'],
            ['slug' => 'price_mr_usd', 'ut_slug' => 'price_mr', 'name' => 'Минимальная розничная цена(USD)'],
            ['slug' => 'price_min_rub', 'ut_slug' => 'price_min_rub', 'name' => 'Минимальная цена(BYN)'],
            ['slug' => 'price_min_usd', 'ut_slug' => 'price_min', 'name' => 'Минимальная цена(USD)'],
            ['slug' => 'norm_hour', 'ut_slug' => 'service', 'name' => 'Нормо-часы'],
        ]);
    }
}
