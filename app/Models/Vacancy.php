<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable = [
        'name',
        'salary',
        'text',
        'link',
        'sort',
        'is_active',
    ];
}
