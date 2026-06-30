<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Receipt extends Model
{
    use HasFactory;

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['uuid', 'receipt_date'];

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class)->withPivot('count')->wherePivot('count', '>', 0)->withTimestamps();
    }

    public function scopeActualDate(Builder $q,  Carbon $date): Builder
    {
        return $q->where('receipt_date', '>=', $date);
    }
}
