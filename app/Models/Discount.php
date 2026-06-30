<?php

namespace App\Models;

use App\Models\Contracts\Discountable;
use App\Models\Traits\Hide;
use App\Models\Traits\Scopes\HasActiveDateScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @method static Builder available()
 * @method Builder scopeAvailable()
 */
class Discount extends Model implements Discountable
{

    use Hide;
    use HasActiveDateScope;

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    protected $fillable = ['uuid', 'name', 'type_price', 'discount_type', 'apply_only_to_7150', 'value', 'date_start', 'date_end', 'agreement_uuid', 'apply_to_mrc', 'is_hide', 'selection_item_type', 'segment_nomenclature_uuid'];
    protected array $defaults = ['value' => 0];

    protected $casts = [
        'conditions_json' => 'json',
        'values_json' => 'json',
    ];

    public function agreements(): BelongsToMany
    {
        return $this->belongsToMany(Agreement::class)->activeDate()->withPivot('date_start', 'date_end')->withTimestamps();
    }

    public function conditions(): HasMany
    {
        return $this->hasMany(DiscountCondition::class)->available()->orderBy('one_time_sales_volume', 'asc');
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class)->activeDate()->withPivot(['agreement_uuid', 'date_start', 'date_end'])->withTimestamps();
    }

    public function segment(): BelongsTo
    {
        return $this->belongsTo(SegmentNomenclature::class, 'segment_nomenclature_uuid', 'uuid');
    }

    public function values(): HasMany
    {
        return $this->hasMany(DiscountValue::class)->orderBy('value', 'desc');
    }

    public function ratio(): Attribute
    {
        return Attribute::make(
            fn(): float => (100 - $this->value) / 100
        );
    }

    public function value(): Attribute
    {
        return Attribute::make(
            fn(): float => collect($this->values_json)->max('value') ?? $this->attributes['value'] ?? 0
            // fn(): float => ($this->values->first()?->value ?? $this->attributes['value'] ?? 0)
        );
    }

    public function volume(): Attribute
    {
        return Attribute::make(
            fn(): float => $this->exists ? ($this->conditions->first()?->one_time_sales_volume ?? 1) : 0
        );
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->notHidden()
            ->activeDate()
            ->whereDoesntHave('conditions')
            ->orWhereHas('conditions', fn(Builder $q): Builder => $q->whereIn('segment_partner_uuid', profile()->segments));
    }

    public function scopeForAll(Builder $query): Builder
    {
        return $query->whereDoesntHave('items');
    }
}
