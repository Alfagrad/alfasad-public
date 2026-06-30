<?php

namespace Database\Seeders;

use App\Models\Amount;
use Illuminate\Database\Seeder;

class AmountsTableSeeder extends Seeder
{
    /**
     * Auto generated seed file.
     */
    public function run()
    {
        $amounts = [
            ['slug' => 'amount', 'ut_slug' => 'amount', 'type' => 'int', 'name' => 'В наличии'],
            ['slug' => 'reserved', 'ut_slug' => 'reserve', 'type' => 'int', 'name' => 'Зарезервировано'],
            ['slug' => 'locked', 'ut_slug' => 'locked', 'type' => 'int', 'name' => 'На другом складе'],
            ['slug' => 'expected', 'ut_slug' => 'expected', 'type' => 'int', 'name' => 'Ожидается'],
            ['slug' => 'expected_date', 'ut_slug' => 'date', 'type' => 'date', 'name' => 'Дата поступления'],
        ];

        foreach ($amounts as $amount) {
            Amount::create($amount);
        }
    }
}
