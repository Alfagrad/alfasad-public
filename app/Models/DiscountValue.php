<?php

namespace App\Models;

use App\Models\Contracts\Discountable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class DiscountValue extends Model implements Discountable
{
    protected $guarded = [];
    protected $fillable = ['discount_uuid', 'price_group_uuid', 'value', 'condition', 'created_at', 'updated_at',];

    // public function value(): Attribute
    // {
    //     return Attribute::make(
    //         fn(float $value): float => minus($value)
    //     );
    // }

    public function price(float $price): float
    {
        return price(percent($price, $this->value));
    }
}
