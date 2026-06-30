<?php

namespace App\Builders;


use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class StorageBuilder
{

    private FilesystemAdapter $storage;

    public function __construct()
    {
        $this->storage = Storage::disk($this->disk);
    }

    public function storage(): FilesystemAdapter
    {
        return $this->storage;
    }
}
