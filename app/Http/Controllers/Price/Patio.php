<?php

namespace App\Http\Controllers\Price;

use App\Models\Item;
use App\Objects\Price\SettingsAgreement;
use App\Objects\Price\SettingsDiscount;
use App\Objects\Price\SettingsNds;
use App\Objects\Price\SettingsPrice;
use Generator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class Patio extends HeaderExcel
{

    protected ?string $priceAppend = 'patio';

    public function __invoke(): BinaryFileResponse
    {
        return $this->download();
    }

    protected function query(Builder $builder): Builder
    {
        return $builder
            ->withPriceOptRaw()
            ->whereHasPivot('attributes', 'is_importer')
            ->whereHasPivot('amounts', 'amount', '>=', 5);
    }

    // protected function items(array|null $uuids = null): Collection
    // {
    //     $items = parent::items($uuids);
    //     $items = $items->filter(fn(Item $item): bool => $item->price_opt_undiscounted->price() >= 20);
    //     return $items;
    // }

    protected function items(array|null $uuids = null): Collection|Generator
    {
        foreach (parent::items($uuids) as $item) {
            if ($item->price_opt_undiscounted->price() >= 20) {
                yield $item;
            }
        }
    }

    public function itemToPrice(Item $item): Collection
    {
        $price = parent::itemToPrice($item);

        $rub = $item->price_opt_raw;
        // $rub = $item->price->opt(new SettingsPrice(new SettingsDiscount(false), new SettingsAgreement(false), new SettingsNds(false)));

        $price['Наличие'] = trim(str_replace('>', '', $price['Наличие']));
        $price = $price->after('Наименование товара', [
            'Наименование как в ТТН' => sprintf('%s страна происхождения-%s', $item->description, $item->country),
            'Цена без НДС' => $rub
        ]);
        $price = $price->after('Наличие', ['Цена импортера без НДС' => $rub]);
        unset($price['Дата поступления']);

        return $price;
    }
}
