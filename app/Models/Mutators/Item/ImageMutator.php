<?php

namespace App\Models\Mutators\Item;

use App\Models\Item;
use App\Models\ItemImage;
use Illuminate\Support\Facades\Storage;
use stdClass;

class ImageMutator
{

    private string $path;
    private bool $isPublic = false;

    public function __construct(private array $attributes, private stdClass|ItemImage $item)
    {
        $this->big();
    }

    private function assetPath(): string
    {
        $path = asset($this->path);

        return $path;
    }

    public function big(): void
    {
        $this->makePathFromObject('image');
    }

    public function exists(): bool
    {
        return is_file($this->publicPath()) || (app()->runningInConsole() && Storage::disk('private_to_public')->exists($this->path));
    }

    private function makePath(?string $name): void
    {
        $this->path = config('filesystems.paths.items') . $name;
    }

    public function mid(): void
    {
        $this->makePathFromObject('image_mid');
    }

    public function path(): string
    {
        return $this->__toString();
    }

    public function public(bool $public = true): self
    {
        $this->isPublic = $public;

        return $this;
    }

    private function publicPath(): string
    {
        $path = public_path($this->path);

        return $path;
    }

    public function sm(): void
    {
        $this->makePathFromObject('image_sm');
    }

    public function __get(string $name): self
    {
        $this->$name();
        return $this;
    }

    public function __toString(): string
    {
        return $this->exists()
            ? ($this->isPublic ? $this->publicPath() : $this->assetPath())
            : '/storage/no-image.jpg';
    }

    private function makePathFromObject(string $key): void
    {
        if ($this->item instanceof ItemImage) {
            $this->makePath($this->item->getRawOriginal($key));
        } else {
            $this->makePath($this->item->$key ?? '');
        }
    }
}
