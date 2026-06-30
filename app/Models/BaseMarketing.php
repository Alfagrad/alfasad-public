<?php

namespace App\Models;

use App\Builders\MarketingBuilder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

abstract class BaseMarketing extends Model
{

    protected MarketingBuilder $marketingBuilder;

    public function __construct()
    {
        $this->marketingBuilder = app(MarketingBuilder::class);
    }

    protected function storage(): FilesystemAdapter
    {
        return Storage::disk($this->marketingBuilder->disk());
    }
}
