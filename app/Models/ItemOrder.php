<?php

namespace App\Models;

use App\Models\Collections\ItemOrders;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;


class ItemOrder extends Pivot
{
    protected $guarded = [];

    protected $fillable = ['order_id', 'item_uuid', 'item_name', 'item_price', 'item_count', 'item_sum_price'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function newCollection(array $models = [])
    {
        return new ItemOrders($models);
    }

    /** Если сумма позиции менее минимальной суммы и товара на складе больше мнминальной суммы */
    public function isLessMin(): Attribute
    {
        return Attribute::make(
            fn(): bool => $this->item_sum_price < config('settings.min_cart_to_order')
            // && ((int)$this->item->amount->value * $this->item_price->price()) > config('settings.min_cart_to_order')
        );
    }
}
