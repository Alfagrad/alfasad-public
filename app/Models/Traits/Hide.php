<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Hide
{

    public function scopeHide(Builder $query): int
    {
        return $query->update(['is_hide' => 1]);
    }

    public function scopeNotHidden(Builder $query): Builder
    {
        return $query->whereNull('is_hide')->orWhere('is_hide', 0);
    }
}
