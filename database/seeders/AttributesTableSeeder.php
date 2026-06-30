<?php

namespace Database\Seeders;

use App\Models\Attribute;
use Illuminate\Database\Seeder;

class AttributesTableSeeder extends Seeder
{
    /**
     * Auto generated seed file.
     */
    public function run()
    {
        $attributes = [
            ['slug' => 'is_hide', 'ut_slug' => 'is_hide', 'type' => 'bool', 'name' => 'Скрыт?'],
            ['slug' => 'in_price', 'ut_slug' => 'in_price', 'type' => 'bool', 'name' => 'Включать в прайс?'],
            ['slug' => 'in_archive', 'ut_slug' => 'in_archive', 'type' => 'bool', 'name' => 'В архиве?'],
            ['slug' => 'is_adjustable', 'ut_slug' => 'adjustable', 'type' => 'bool', 'name' => 'Регулируемый?'],
            ['slug' => 'is_component', 'ut_slug' => 'is_component', 'type' => 'bool', 'name' => 'Запчать?'],
            ['slug' => 'is_new_item', 'ut_slug' => 'is_new_product', 'type' => 'bool', 'name' => 'Новинка?'],
            ['slug' => 'date_new_item', 'ut_slug' => 'date_new_product', 'type' => 'date', 'name' => 'Дата появления новинки'],
            ['slug' => 'is_spec_price', 'ut_slug' => 'spec_price', 'type' => 'bool', 'name' => 'Спецпредложение?'],
            ['slug' => 'is_importer', 'ut_slug' => 'importer', 'type' => 'bool', 'name' => 'Первый поставщик?'],
        ];

        foreach ($attributes as $attribute) {
            Attribute::create($attribute);
        }
    }
}
