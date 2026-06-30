<?php

namespace App\Logging;

use App\Logging\Interfaces\Loggable;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

abstract class FileLogger implements Loggable
{

    protected Filesystem $storage;
    protected string $folder = '';

    public function __construct()
    {
        $this->storage = $this->storage();
        $this->folder();
    }

    public function __invoke(string $content): void
    {
        $name = $this->name();
        $this->storage->append($name, $content);
    }

    /**
     * Создает экземпляр класса Filesystem(Storage)
     * @param string|null $disk
     * @return Filesystem
     */
    public function storage(?string $disk = null): Filesystem
    {
        return Storage::disk($disk ?? $this->disk());
    }

    /**
     * Диск
     * @return string
     */
    public function disk(): string
    {
        return config('filesystems.default');
    }

    /**
     * Папка
     * @return string
     */
    public function folder(string $folder = ''): self
    {
        return $this;
    }

    /**
     * Базовое имя файла
     * @param string $file
     * @return string
     */
    abstract public function file(): string;

    /**
     * Расширение 
     * @return string
     */
    public function extension(): string
    {
        return 'xml';
    }

    /**
     * Имя файла
     * @return string
     */
    public function name(): string
    {
        return sprintf('%s/%s.%s', $this->folder, $this->file(), $this->extension());
    }
}
