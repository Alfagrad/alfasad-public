<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\SaleProduct;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnSalesProduct extends Model
{
    use HasFactory;

    protected $table = 'return_sales_products';

    protected $guarded = [];

    protected $fillable = [
        'sale_product_id',
        'type',
        'return_sale_product_amount',
        'status',
    ];

    public function returnSale(): BelongsTo
    {
        return $this->belongsTo(ReturnSale::class);
    }

    public function saleProduct(): BelongsTo
    {
        return $this->belongsTo(SaleProduct::class);
    }
}
