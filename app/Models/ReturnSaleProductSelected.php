<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnSaleProductSelected extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'partner_unp',
        'sale_product_id',
        'profile_id',
        'count',
    ];

    public function saleProduct()
    {
        return $this->belongsTo(SaleProduct::class);
    }
}
