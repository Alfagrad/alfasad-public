<?php

namespace App\Actions;

use App\Models\Item;
use App\Enums\Quality;

class Cheap
{

    public function __construct(private Item $item) {}

    public function item(Item $item): self
    {
        $this->item = $item;

        return $this;
    }

    public function sync(array|string $uuids): void
    {
        $uuids = (array)$uuids;

        $quality = $this->item->attributes()
                    ->where('slug', 'quality')
                    ->first()?->pivot?->value;

        if ($quality === Quality::New->value) {
            $this->item->cheaps()->sync($uuids);

            return;
        }

        if ($quality === Quality::Cheap->value) {
            $this->item->cheap_original()->syncWithoutDetaching($uuids);

            return;
        }
    }
}
