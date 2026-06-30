<?php

namespace App\Models;

use App\Enums\Agreements;
use App\Models\Contracts\Discountable;
use App\Models\Traits\Hide;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Agreement extends Model implements Discountable
{

    use Hide;

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    protected $fillable = ['uuid', 'partner_uuid', 'segment_partner_uuid', 'unp', 'name', 'date', 'date_end', 'formula', 'is_hide', 'price_type_uuid'];

    public function price_types(): BelongsToMany
    {
        return $this->belongsToMany(PriceType::class, 'price_type_uuid', 'uuid');
    }

    public function price_type(): BelongsTo
    {
        return $this->belongsTo(PriceType::class, 'price_type_uuid', 'uuid');
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class)->withPivot(['price', 'formula'])->withTimestamps();
    }

    public function price_groups(): BelongsToMany
    {
        return $this->belongsToMany(PriceGroup::class)->withPivot(['price_type_uuid'])->withTimestamps();
    }

    public function fullName(): Attribute
    {
        return Attribute::make(
            fn() => $this->formula && app('isClient')
                ? sprintf('%s (%s%s%s)', $this->name, $this->formula > 0 ? '+' : 'до ', $this->formula, '%')
                : $this->name
        );
    }

    public function isClientService(): Attribute
    {
        return Attribute::make(fn(): bool => $this->uuid === Agreements::ClientService->value);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->dateStart()->dateEnd()->notHidden();
    }

    public function scopeDateStart(Builder $query): Builder
    {
        return $query->where('date', null)->orWhere('date', '<=', date('Y-m-d'));
    }

    public function scopeDateEnd(Builder $query): Builder
    {
        return $query->where(function ($query) {
            $query->where('date_end', null)->orWhere('date_end', '>=', date('Y-m-d'));
        });
    }

    public function scopeFree(Builder $query): Builder
    {
        return $query->whereNull('segment_partner_uuid')->orWhere('segment_partner_uuid', '');
    }

    public function scopeSegmented(Builder $query, array|string|Collection $segments): Builder
    {
        $segments = match (true) {
            is_string($segments) => [$segments],
            $segments instanceof Collection => $segments->pluck('uuid')->all(),
            default => $segments
        };

        return $query->whereIn('segment_partner_uuid', $segments);
    }
}
