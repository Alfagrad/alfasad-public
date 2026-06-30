<?php

namespace App\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class FilesBase
{

    protected FilesystemAdapter $storage;
    protected MakeDirectory $makeDirectory;
    protected array $handled = [];
    protected bool $status = false;

    public function __construct(protected ?Model $model = null)
    {
        $this->storage = Storage::disk('ut_1c8');
        // $this->storage = Storage::disk('ut_job');
        $this->makeDirectory = new MakeDirectory($this->storage);
    }

    protected function copyFile(string $from, string $to): bool
    {
        return $this->storage->compare($from, $to) || $this->storage->copy($from, $to);
    }

    public function model(Model $model): self
    {
        $this->model = $model;
        return $this;
    }

    /**
     * Изменить статус
     */
    public function status(bool $status = true): self
    {
        $this->status = $status;
        return $this;
    }
}
