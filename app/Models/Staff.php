<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Staff extends Model
{

    use HasFactory;


    protected $fillable = [
        'uuid',
        'assistant_uuid',
        'invalid',
        'email',
        'name',
        'fio',
        'gender',
        'position',
        'saler',
        'phone',
        'telegram',
        'viber',
        'skype',
        'bitrix',
    ];
    public function assistant(): BelongsTo
    {
        return $this->belongsTo(self::class, 'assistant_uuid', 'uuid');
    }

    public function partners(): HasMany
    {
        return $this->hasMany(Customer::class, 'manager', 'uuid');
    }
    public function assistantPartners($managerUuid)
    {
        return Customer::where('manager', $managerUuid);
    }
}
