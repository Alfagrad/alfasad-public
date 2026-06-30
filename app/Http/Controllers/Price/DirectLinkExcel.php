<?php

namespace App\Http\Controllers\Price;

use App\Models\Item;
use App\Models\User;
use App\Repositories\ItemRepository;
use Generator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DirectLinkExcel extends Excel
{

    public function __invoke(?User $user = null): BinaryFileResponse|View
    {
        $start = microtime(true);
        $startMemory = memory_get_usage();

        if ($user) {
            auth()->login($user);
        }
        $price = $this->download();

        $time = round(microtime(true) - $start, 2);
        $memory = round((memory_get_usage() - $startMemory) / 1024 / 1024, 2);

        return $price;
    }

    public function itemToPrice(Item $item): Collection
    {
        $price = parent::itemToPrice($item);

        $price = $price->after('Наименование товара', ['Цена USD' => '']);
        $price = $price->after('Цена BYN', ['Розн USD' => '']);
        $price = $price->after('Бренд', ['Импортер' => $item->is_importer]);
        $price = $price->after('Код ТН ВЭД', ['Регулируемый' => $item->is_adjustable]);

        return $price;
    }

    protected function items(array|null $uuids = null): Generator|Collection
    {
        $query = Item::query()
            ->when(
                $uuids,
                fn($query) => $query->whereIn('category_uuid', $uuids),
                fn($query) => $query->whereHas('category', fn($query) => $query->select(['uuid'])->notHidden()),
            );

        $query = ItemRepository::price($query, profile()->price_settings()->first()?->include_logistics_stage);

        $items = $query
            ->get()
            ->where(fn($item) => $item->price_opt->price() && $item->price_mr->price())
            ->collect();
        $items = ItemRepository::clarificationPriceGroups($items);

        foreach ($items as $item) {
            yield $item;
        }
    }
}
