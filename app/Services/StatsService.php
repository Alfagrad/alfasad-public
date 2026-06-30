<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ItemViewStat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class StatsService
{
    public static function getCategoriesTree(): Collection
    {
        return Category::notHidden()
            ->with(['descendants'])
            ->where('parent_uuid', null)
            ->whereNotIn('id_1c', [20070, 193])
            ->orderBy('default_sort')
            ->get([
                'name',
                'uuid',
            ]);
    }

    public static function filterItemViews(
        int $offset = 0,
        int $limit = 10,
        ?Carbon $dateFrom = null,
        ?Carbon $dateTo = null,
        ?array $categories = null,
        string $orderBy = 'date',
        string $orderDirection = 'asc'
    ): array {
        $recordsTotal = ItemViewStat::count();

        if ($dateFrom >= now() || $dateFrom > $dateTo || ! $categories) {
            return [
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => 0,
                'data' => [],
            ];
        }

        $query = ItemViewStat::with(['item.category'])
            ->where('date', '>=', $dateFrom ?? now()->firstOfMonth())
            ->where('date', '<=', $dateTo ?? now());

        if ($categories[0] !== 'all') {
            $query->whereHas('item', fn (Builder $query) => $query->whereIn('category_uuid', $categories));
        }

        match ($orderBy) {
            'date' => $query->orderBy('date', $orderDirection),
            'item' => $query
                ->join('items', 'item_view_stats.item_uuid', '=', 'items.uuid')
                ->orderBy('items.name', $orderDirection),
            'category' => $query
                ->join('items', 'item_view_stats.item_uuid', '=', 'items.uuid')
                ->join('categories', 'items.category_uuid', '=', 'categories.uuid')
                ->orderBy('categories.name', $orderDirection),
            'authorizedCount' => $query->orderBy('authorized_count', $orderDirection),
            'anonymousCount' => $query->orderBy('anonymous_count', $orderDirection),
        };

        $recordsFiltered = $query->count();

        $data = $query
            ->offset($offset)
            ->limit($limit)
            ->get()
            ->map(fn (ItemViewStat $itemViewStat) => [
                'date' => $itemViewStat->date->format('Y-m-d'),
                'item' => $itemViewStat->item->name,
                'category' => $itemViewStat->item->category->name,
                'authorizedCount' => $itemViewStat->authorized_count,
                'anonymousCount' => $itemViewStat->anonymous_count,
            ]);

        return compact('recordsTotal', 'recordsFiltered', 'data');
    }
}
