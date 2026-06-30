<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class SaleProduct extends Model
{
    use HasFactory;

    protected $table = 'sale_products';
    
    protected $guarded = [];

    protected $fillable = ['sale_id', 'uuid_product', 'uuid_party', 'amount', 'price'];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function returnSalesProduct(): HasMany
    {
        return $this->hasMany(ReturnSalesProduct::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'uuid_product', 'uuid');
    }

    public function scopeAllCustomerProductSale($query, $productUuid, $contractorUnp)
    {
        return $query->where('uuid_product', $productUuid)
            ->whereHas('sale', function($query) use ($contractorUnp) {
                $query->where('unp_contractor', $contractorUnp);
            });
    }

    public function scopeWithTotalAmount($query)
    {
        return $query->select([
            'sale_products.*',
            DB::raw('(
                SELECT SUM(sp2.amount) 
                FROM sale_products sp2 
                JOIN sales s2 ON s2.id = sp2.sale_id
                WHERE sp2.uuid_product = sale_products.uuid_product 
                AND s2.unp_contractor = sales.unp_contractor
            ) as total_amount')
        ])
        ->join('sales', 'sale_products.sale_id', '=', 'sales.id');
    }
}
