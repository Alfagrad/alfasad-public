<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    protected $guarded = [];

    protected $fillable = [
        'uuid',
        'type',
        'unp',
        'legal_name',
        'working_name',
        'address',
        'partner',
        'manager',
    ];
}
