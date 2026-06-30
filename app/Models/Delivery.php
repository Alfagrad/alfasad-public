<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * App\DeliveryType
 *
 * @property int $id
 * @property string $text
 * @property int $action
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @method static \Illuminate\Database\Query\Builder|\App\DeliveryType whereAction($value)
 * @method static \Illuminate\Database\Query\Builder|\App\DeliveryType whereCreatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\App\DeliveryType whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\DeliveryType whereText($value)
 * @method static \Illuminate\Database\Query\Builder|\App\DeliveryType whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Delivery extends Model
{

    protected $fillable = ['text', 'action'];

    public function text(): Attribute
    {
        return Attribute::make(function (?string $value): string {
            $value ??= '';
            return profile()->role->isClient()
                ? $value
                : Str::of($value)->before('(')->trim();
        });
    }
}
