<?php

namespace App\Http\Controllers\Price;

use App\Http\Controllers\Price\Excel;
use App\Models\Item;
use Illuminate\Support\Collection;
use App\Exports\BriefPriceExcel;

class BriefExcel extends Excel
{
    protected string $exportClass = BriefPriceExcel::class;
    protected ?string $priceAppend = 'brief';

    public function itemToPrice(Item $item): Collection
    {
        return collect([
            'Код' => (string)$item->id_1c,
            'Наименование товара' => (string)$item->name,
            'Цена BYN' => (string)$item->price_opt->price(),
            'Бренд' => (string)$item->brand_name,
        ]);
    }

    protected function categoryHeader(string $categoryName): Collection
    {
        return collect([
            'Код' => 'CATEGORY_HEADER',
            'Наименование товара' => $categoryName,
            'Цена BYN' => '',
            'Бренд' => '',
        ]);
    }

    protected function emptyRow(): Collection
    {
        return collect(array_fill(0, 4, ''));
    }
}
