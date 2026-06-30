<?php

namespace App\Http\Controllers\Price;

use App\Models\Item;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Str;

class Mile extends HeaderExcel
{

    protected ?string $priceAppend = 'mile';

    public function __invoke(): BinaryFileResponse
    {
        return $this->download();
    }


    public function itemToPrice(Item $item): Collection
    {
        $address = cache()->remember('serviceAddress', now()->addDay(), fn() => Str::of(setting('actual_address'))->stripTags()->squish());
        $price = parent::itemToPrice($item);

        $price['Адрес сервисного центра'] = $address;

        return $price;
    }
}
