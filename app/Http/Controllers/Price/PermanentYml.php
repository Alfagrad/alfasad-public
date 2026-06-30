<?php

namespace App\Http\Controllers\Price;

use Illuminate\Support\Collection;

class PermanentYml extends Yml
{

    public function download(array|null|Collection $items = null): string
    {
        $items = $items ?? $this->items();

        $price = $this->generate($items);

        $file = $this->createFile($price, sprintf('../../%s/alfastok.yml', config('app.name')));

        return $file;
    }

    public function downloadRetail(array|null|Collection $items = null): string
    {
        $items = $items ?? $this->items();

        $price = $this->generateRetail($items);

        $file = $this->createFile($price, sprintf('../../%s/7150.yml', config('app.name')));

        return $file;
    }
}
