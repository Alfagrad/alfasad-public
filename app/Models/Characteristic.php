<?php

namespace App\Models;

use App\Models\Scopes\NotHiddenScope;
use App\Models\Traits\Hide;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Characteristic extends Model
{

    use Hide;

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    protected $fillable = ['uuid', 'name'];

    protected static function booted(): void
    {
        static::addGlobalScope(new NotHiddenScope);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class)->withPivot('value')->withTimestamps();
    }
}
