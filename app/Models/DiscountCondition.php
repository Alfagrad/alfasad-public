<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Eloquent\Model;

class DiscountCondition extends Model
{
    protected $guarded = [];
    protected $fillable = ['discount_uuid', 'segment_partner_uuid', 'one_time_sales_volume'];

    protected array $defaults = [
        'one_time_sales_volume' => 1
    ];

    public function scopeAvailable(Builder $query, ?array $segmentPartnerUuids = null): Builder
    {
        return $query;
        if (!$segmentPartnerUuids) {
            $user = auth()->user()?->load('profile.partner.segments');
            $segmentPartnerUuids = $user?->profile?->partner?->segments->pluck('uuid')->all() ?? [];
        }
        return $query->whereNull('segment_partner_uuid')
            ->orWhereIn('segment_partner_uuid', $segmentPartnerUuids);
    }
}
