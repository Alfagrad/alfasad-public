<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class BaseCacheRepository
{

    protected string $key;
    protected Model $model;
    protected int $ttl = 60 * 60 * 24;

    public function __construct()
    {
        $class = str_replace('Repository', '', class_basename(get_class($this)));
        $this->key ??= Str::plural(strtolower($class));
        $this->model ??= app()->make(resolve(config('app.models_path') . $class)::class);
    }

    public function forever(callable $query): Collection
    {
        if (!cache()->has($this->key)) {
            cache()->forever($this->key, call_user_func($query));
        }
        return cache($this->key);
    }

    public function forget(): void
    {
        cache()->forget($this->key);
    }

    public function remember(callable $query): Collection
    {
        return cache()->remember($this->key, $this->ttl, $query);
    }
}
