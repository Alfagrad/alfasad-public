<?php

namespace App\Actions\Catalogue;

use App\Actions\Catalogue\Handlers\GroupByItem;
use App\Actions\Catalogue\Handlers\Mapping;
use App\Actions\Catalogue\Queries\ItemImages;
use App\Actions\Catalogue\Queries\ItemPrices;
use Illuminate\Support\Collection;

class Catalogue
{

    public function __construct(private GroupByItem $group, private Mapping $mapping) {}

    public function __invoke(Collection $items): Collection
    {
        $uuids = $items->pluck('uuid');

        $prices = app(ItemPrices::class)($uuids);
        $images = app(ItemImages::class)($uuids);

        // dd(($this->group)($prices), ($this->group)($images));

        foreach ($items as $item) {
            $uuid = $item->uuid;
            $item->setRelation('prices', $this->mapping->__invoke($this->group->__invoke($prices), $uuid));
            $item->setRelation('images', $this->mapping->__invoke($this->group->__invoke($images), $uuid, 'image'));
        }

        return $items;
    }
}
