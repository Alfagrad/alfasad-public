<?php

namespace App\Http\Controllers\Catalogue\Queries\Traits;

use App\Repositories\CategoryRepository;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

trait CanCalculateCount
{

    /**
     * Возвращает УУИДЫ категорий с суммарным количеством товаров БОЛЕЕ указанного
     *
     * @param array|Collection $uuids
     * @param integer $min
     * @return array
     */
    public function calculateCount(array|Collection $uuids, ?callable $itemsBuilder = null, int $min = 15): array
    {
        $itemsBuilder = $itemsBuilder ?? fn(Builder $q): Builder => $q; // closure для добавления условий к подзапросу для подсчета товаров

        /** Получаем количества товаров в каждой категории */
        $counts = app(CategoryRepository::class)->itemsCount($uuids, $itemsBuilder)->values()->splice($this->lazyOffset);

        /** Получаем ууиды категорий с определенным суммарным количеством товара */
        $sum = 0;
        $result = [];
        foreach ($counts as $count) {
            $sum += $count->items_count;
            $result[] = $count->uuid;
            if ($sum >= $min) {
                break;
            }
        }

        return $result;
    }
}
