<?php

namespace App\Models;

use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Scheme extends Model
{

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];

    protected $fillable = ['uuid', 'name', 'image'];

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'item_scheme', 'scheme_uuid', 'item_uuid')->withTimestamps();
    }

    public function spares(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'scheme_spare', 'scheme_uuid', 'spare_uuid')->available()->withPivot('amount', 'position')->withTimestamps();
    }



    // public function getItem()
    // {
    //     return $this->belongsTo('App\Models\Item', 'item_id', '1c_id');
    // }

    // public function getSchemeParts()
    // {
    //     return $this->hasMany('App\Models\SchemeParts', 'scheme_id', 'scheme_id');
    // }
}
