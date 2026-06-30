<?php

namespace App\Actions\Catalogue\Handlers;

use Illuminate\Support\Collection;
use stdClass;

class Mapping
{

    /** Формирует коллекцию из объекта c ключом УУИД товара  */
    public function __invoke(Collection $data, string $uuid, string $key = 'slug'): Collection
    {
        $data = $data->get($uuid, collect())->mapWithKeys(fn(stdClass $e): array => [strtolower($e->$key) => collect($e)->forget('item_uuid')]);
        return $data;
    }
}
