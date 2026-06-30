<?php

namespace App\Models;

use App\Models\Traits\Hide;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{

    use Hide;

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';

    protected $fillable = ['uuid','name','image','site'];
}
