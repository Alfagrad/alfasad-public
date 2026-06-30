<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfileRealization extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'unp',
        'realization_sum',
    ];

    public function profile(): HasMany
    {
        return $this->hasMany(Profile::class, 'unp', 'unp');
    }
}
