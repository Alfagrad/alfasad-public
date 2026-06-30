<?php

namespace App\Repositories;

use Illuminate\Support\Collection;

class MenuSiteRepository extends BaseCacheRepository
{

    public function all(): Collection
    {
        return $this->forever(fn () => $this->model->with(['subMenu' => function ($query) {
            $query->where('is_active', 1)->orderBy('pos', 'ASC');
        }])->where('is_active', 1)->where(fn ($query) => $query->where('parent_id', 0)->orWhereNull('parent_id'))->orderBy('pos')->get());
    }
}
