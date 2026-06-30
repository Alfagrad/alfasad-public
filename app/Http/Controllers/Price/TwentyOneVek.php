<?php

namespace App\Http\Controllers\Price;

use App\Http\Controllers\Price\Evroopt;
use App\Models\Agreement;
use App\Models\Item;
use App\Models\Partner;
use App\Models\Profile;
use App\Models\User;
use Generator;
use App\Repositories\ItemRepository;
use App\Support\Factories\AmountValueObjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TwentyOneVek extends Evroopt
{

    public function __invoke()
    {
        $user = new User();
        $profile = new Profile();
        $profile->setRelation('agreement', Agreement::whereUuid('ebbe56e3-8b88-11ef-bd13-000c29350c64')->first());
        $profile->setRelation('partner', Partner::whereUuid('69412020-7711-11ee-a93b-000c2992d939')->first());
        $user->setRelation('profile', $profile);
        auth()->login($user);

        parent::__invoke();
    }

    protected function getHeader(): array
    {
        $header = parent::getHeader();
        $header[0][] = '=hyperlink("https://alfastok.by/shopsvec";"ОБНОВИТЬ КАТАЛОГ")';
        return $header;
    }

    protected function items(array|null $uuids = null): Generator|Collection
    {
        $reservedUuids = $this->reservedItems();
    
        $query = Item::query()
             ->where(function(Builder $query) use ($uuids) {
                $query
                    ->whereHas('amounts', fn(Builder $q) => $q->where('value', '>=', $this->minAmount ?? 1))
                    ->when($uuids, fn(Builder $q): Builder => $q->whereIn('category_uuid', $uuids))
                    ->when(!$uuids, fn(Builder $q): Builder => $q->whereHas('category', fn(Builder $q): Builder => $q->select(['uuid'])->notHidden()));
            })
            ->orWhereIn('items.uuid', $reservedUuids);
        
        $query = ItemRepository::priceWithReservedItems($query, $this->twentyOneVekPartnerUuid);
        $query = $this->query($query);
        
        $items = $query->get();
        $items = ItemRepository::clarificationPriceGroups($items);

        foreach ($items as $item) {
            yield $item;
        }
    }

    protected function query(Builder $builder): Builder
    {
        return $builder->whereHasPivot('attributes', 'individual_packaging');
    }

    protected function getSpreadSheetId(): string
    {
        return config('google_sheet.google_sheet_id_vek');
    }

    protected string $twentyOneVekPartnerUuid = '2ae330ce-772b-11ee-a93b-000c2992d939';

    protected ?Collection $reservesCache = null;

    public function itemToPrice(Item $item): Collection
    {
        $price = parent::itemToPrice($item);
        
        $baseAmount = $item->getRawOriginal('amount') ?? 0;
        
        $reserveAmount = $this->getReserveAmount($item->uuid);
        
        $totalAmount = $baseAmount + $reserveAmount;
        
        $expected = $item->getRawOriginal('expected') ?? 0;
        $expectedDate = $item->getRawOriginal('expected_date') ?? '';
        
        $customAmount = AmountValueObjectFactory::make(
            $totalAmount,
            $expected,
            $expectedDate
        );

        $price['Наличие'] = (string)$customAmount->short($this->minAmount ?? null);
        
        return $price;
    }

    /**
     * Получает сумму резерва для товара
     */
    protected function getReserveAmount(string $itemUuid): int
    {
        if ($this->reservesCache === null) {
            $this->loadReserves();
        }
        
        return (int)($this->reservesCache->get($itemUuid) ?? 0);
    }

    /**
     * Загружает все резервы для партнера 21vek одним запросом
     */
    protected function loadReserves(): void
    {
        $this->reservesCache = DB::table('reserves')
            ->where('partner_uuid', $this->twentyOneVekPartnerUuid)
            ->select('item_uuid', DB::raw('SUM(reserve_amount) as total_reserve'))
            ->groupBy('item_uuid')
            ->get()
            ->keyBy('item_uuid')
            ->map(fn($row) => (int)$row->total_reserve);
    }

    protected function reservedItems(): array
    {
        return DB::table('reserves')
            ->where('partner_uuid', $this->twentyOneVekPartnerUuid)
            ->select('item_uuid')
            ->groupBy('item_uuid')
            ->get()
            ->pluck('item_uuid')
            ->toArray();
    }
}
