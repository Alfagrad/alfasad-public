<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilePriceSetting extends Model
{

    protected $fillable = [
        'profile_id',
        'agreement_uuid',
        'is_active',
        'include_logistics_stage',
    ];

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(Agreement::class)->withDefault();
    }
}
