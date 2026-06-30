<?php

namespace App\Models;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'uuid_document',
        'type',
        'type_document',
        'number',
        'date',
        'uuid_organization',
        'uuid_contractor',
        'unp_contractor',
        'uuid_partner',
        'uuid_contract',
        'uuid_agreement',
        'uuid_storage'
    ];

    public function products(): HasMany
    {
        return $this->hasMany(SaleProduct::class, 'uuid_product', 'uuid');
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class, 'uuid_partner', 'uuid');
    }
}
