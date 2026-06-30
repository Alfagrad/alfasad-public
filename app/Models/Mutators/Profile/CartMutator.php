<?php

namespace App\Models\Mutators\Profile;

use App\Models\Cart;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class CartMutator
{

    public function __construct(private Profile $profile) {}

    public function get(int|null|string $id): Cart
    {
        return $this->all()->where('id', $id)->first() ?? $this->main() ?? new Cart;
    }

    public function main(): Cart
    {
        return $this->all()->first();
    }

    public function all(): Collection
    {
        $carts = $this->profile->carts;
        $carts = $this->createInFotExists($carts);
        return $carts->count() > 0 ? $carts : collect([new Cart]);
    }

    /** Для миникорзины в шапке */
    public function mini(): Collection
    {
        $carts = profile()
            ->carts()
            ->select('id', 'profile_id', 'name')
            ->with(['items' => fn(BelongsToMany $q): BelongsToMany => $q->select('uuid')->withPriceOpt()])
            ->get();
        $carts = $this->createInFotExists($carts);
        return $carts->count() > 0 ? $carts : collect([new Cart]);
    }

    private function createInFotExists(Collection $carts): Collection
    {
        if ($carts->count() <= 0 && $this->profile->exists) {
            $carts = collect([$this->profile->carts()->create()]);
        }
        return $carts;
    }

    public function refresh(): void
    {
        $this->profile->load('carts');
    }
}
