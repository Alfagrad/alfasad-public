<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NomenclatureType extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'name',
        'parent_uuid',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(NomenclatureType::class, 'parent_uuid', 'uuid');
    }

    public function children(): HasMany
    {
        return $this->hasMany(NomenclatureType::class, 'parent_uuid', 'uuid');
    }
}
