<?php

namespace App\Models\Traits\Item;

use App\Enums\Attributes;
use App\Support\Scopes\Item\MaxCaseScope;
use App\Models\Traits\Item\Base\EnumScopes;
use App\Support\Scopes\Item\WithAttributeScope;
use Illuminate\Contracts\Database\Eloquent\Builder;

trait AttributeScopes
{

    public function scopeWithAttributeQuantityStep(Builder $query, string $alias = 'quantity_step'): Builder
    {
        return $query->withPrice($alias, Attributes::quantity_step->value);
    }

    // public function scopeWithAttribute(Builder $query, string $alias, int $attributeId): Builder
    // {
    //     return (new WithAttributeScope($alias, $attributeId))->__invoke($query);
    // }

    /** ------------------------------------------ */

    // public function scopeWithAttributeQuality(Builder $query, string $alias = 'quality'): Builder
    // {
    //     return $this->getScope($query, $alias, 'quality');
    // }

    public function scopeWithAttributes(Builder $query, ...$attributeNames): Builder
    {
        $attributes = Attributes::onlyIfNotEmpty(...$attributeNames);

        foreach ($attributes as $attribute) {
            $query->withAttribute($attribute);
        }

        $query->leftJoin('attribute_item', 'items.uuid', '=', 'attribute_item.item_uuid');

        return $query;
    }

    public function scopeWithAttribute(Builder $query, Attributes $attribute): Builder
    {
        return app(MaxCaseScope::class)->__invoke($query, ...$attribute->toScope());
    }
}
