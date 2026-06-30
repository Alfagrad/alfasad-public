<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReturnSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid_partner',
        'unp',
        'comment',
        'status',
    ];

    public function returnSalesProducts(): HasMany
    {
        return $this->hasMany(ReturnSalesProduct::class);
    }
}
