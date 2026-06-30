<?php

namespace App\Models;

use App\Models\Traits\Hide;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceGroup extends Model
{

    use Hide;

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';

    protected $fillable = ['uuid', 'name', 'description', 'is_hide'];

    use HasFactory;
}
