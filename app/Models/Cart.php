<?php

namespace App\Models;

use Google\Service\Datastore\GoogleDatastoreAdminV1beta1CommonMetadata;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute as AttributeAlias;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Cart
 *
 * @property int $id
 * @property int $profile_id
 * @property int $item_id
 * @property int $count
 * @property int $cart_order_id
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon $created_at
 * @property-read \App\Item $item
 * @method static \Illuminate\Database\Query\Builder|\App\Cart whereCount($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Cart whereCreatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Cart whereId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Cart whereItemId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Cart whereProfileId($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Cart whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Cart extends Model
{
    protected $guarded = ['id'];

    protected $fillable = ['name', 'profile_id'];

    protected array $defaults = ['name' => 'Основная'];

    public function items(?string $uuid = null): BelongsToMany
    {
        $relation = $this
            ->belongsToMany(Item::class)
            ->available()
            ->withPivot('count', 'price')
            ->withTimestamps();

        if (is_string($uuid)) {
            $relation->where('uuid', $uuid);
        }

        return $relation;
    }

    // Количество штук
    public function amount(): AttributeAlias
    {
        return AttributeAlias::make(fn(): int => $this->items->sum('pivot.count'));
    }

    public function positions(): AttributeAlias
    {
        return AttributeAlias::make(fn(): int => $this->items->count());
    }

    public function sum(): AttributeAlias
    {
        return AttributeAlias::make(fn(): float => $this->items->sum(fn(Item $item): float => $item->pivot->count * $item->pivot->price));
    }

    public function scopeMy(Builder $query): Builder
    {
        return $query->where('profile_id', auth()->user()->profile->id);
    }

    public function __get($key)
    {
        $result = parent::__get($key);
        $result = match ($key) {
            'items' => $result->keyBy('uuid'),
            default => $result
        };
        return $result;
    }
}
