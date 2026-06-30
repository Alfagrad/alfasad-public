<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait Delete
{

    public function scopeSetDeleted(Builder $query): int
    {
        return $query->update(['deleted' => 1]);
    }

    public function setDeleted(): int
    {
        return $this->update(['deleted' => 1]);
    }
}
