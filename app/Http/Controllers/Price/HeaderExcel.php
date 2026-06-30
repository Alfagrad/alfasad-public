<?php

namespace App\Http\Controllers\Price;

use App\Http\Controllers\Price\Excel;
use App\Exports\PriceExcel;
use App\Models\Item;
use Illuminate\Support\Collection;

class HeaderExcel extends Excel
{
    protected string $exportClass = PriceExcel::class;

    public function itemToPrice(Item $item): Collection
    {
        $price = parent::itemToPrice($item);
        $price = $price->merge(
            collect([
                'Поставщик' => $item->render->importer(),
                'Оптовая надбавка' => $item->render->adjustableMarkup(),
                'Регулируемый' => ($item->attribute('is_adjustable') == '1') ? 'да' : 'нет',
            ])
        );
        return  $price;
    }
}
