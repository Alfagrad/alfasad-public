<?php

namespace App\Models;

use App\Enums\PriceSegmentPartner;
use App\Models\Traits\Delete;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Support\Facades\DB;

class Partner extends Model
{

    use Delete;

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    protected $fillable = ['uuid', 'parent_uuid', 'name', 'address', 'warehouse', 'staff_uuid', 'phone', 'site', 'latitude', 'longitude', 'brands', 'logo', 'deleted'];

    public function manager()
    {
        return $this->hasOne('App\Models\Manager', 'email', 'manager');
    }

    public function childs(): HasMany
    {
        return $this->hasMany(self::class, 'parent_uuid', 'uuid');
    }

    public function partners(): EloquentBuilder
    {
        return $this->where('parent_uuid', $this->uuid);
    }

    public function segments(): BelongsToMany
    {
        /** Добавлен where partner_uuid, т.к. в корзине подтягиваются все возможные сегменты, вместо одного нужного */
        return $this->belongsToMany(SegmentPartner::class)->wherePivot('partner_uuid', $this->uuid)->withTimestamps();
    }

    public function priceSegment(): Attribute
    {
        return Attribute::make(fn(): PriceSegmentPartner => PriceSegmentPartner::first(profile()->partner->segments->pluck('uuid')->all()));
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_uuid', 'uuid');
    }
}
