<?php

namespace App\Models;

class FlashWindow extends Model
{
    protected $fillable = ['title', 'content', 'type', 'is_active', 'meta','is_timer','end_at'];

    protected $casts = [
        'meta' => 'array',
    ];

    public static function active()
    {
        return self::where('is_active', true)->get();
    }
}
