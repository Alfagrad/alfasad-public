<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Block
{

    public function scopeBlock(Builder $query): int
    {
        return $query->update(['is_blocked' => 1]);
    }

    public function block(): int
    {
        return $this->update(['is_blocked' => 1]);
    }
}
