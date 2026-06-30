<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemViewStat extends Model
{
    protected $fillable = [
        'item_uuid',
        'date',
        'authorized_count',
        'anonymous_count',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public $timestamps = false;

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_uuid', 'uuid');
    }

    public static function incrementView(string $uuid, bool $authorized = false): void
    {
        static::query()->updateOrCreate(
            [
                'item_uuid' => $uuid,
                'date' => now()->toDateString(),
            ],
            [
                'authorized_count' => DB::raw('authorized_count + '.($authorized ? 1 : 0)),
                'anonymous_count' => DB::raw('anonymous_count + '.($authorized ? 0 : 1)),
            ]
        );
    }
}
