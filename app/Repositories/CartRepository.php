<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CartRepository
{

    public function all(): Collection
    {
        return $this->query()->get();
    }

    public function byCartId(?int $cartId = null): Collection
    {
//        return
//        return collect([]);
//        return $this->query()->where('cart_order_id', $cartOrderId)->get();
    }

    private function query(): HasMany
    {
        return profile()->carts()->with([
            'items' => fn(BelongsToMany $builder): BelongsToMany => $builder->with('discounts', 'prices')
        ]);
    }

}
