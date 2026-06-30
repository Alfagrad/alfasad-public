<?php

namespace App\Actions;

use Illuminate\Filesystem\FilesystemAdapter;

class MakeDirectory
{

    private string $directory = '';
    private string $file = '';

    public function __construct(private ?FilesystemAdapter $storage = null)
    {
    }

    public function fromFile(string $path): self
    {
        $directory = explode('/', $path);
        $this->file = array_pop($directory);
        $this->directory = implode('/', $directory);

        if ($this->directory && !$this->storage->exists($this->directory)) {
            $this->storage->makeDirectory($this->directory);
        }

        return $this;
    }

    public function storage(FilesystemAdapter $storage): self
    {
        $this->storage = $storage;
        return $this;
    }
}
