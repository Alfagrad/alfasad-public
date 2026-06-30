<?php

namespace App\Helpers;

class Path
{

    private string $path = '';
    private bool $public = false;

    public function common(?string ...$appends): self
    {
        return $this->input(...$appends);
    }

    public function brands(?string ...$appends): self
    {
        $this->path = $this->concatenate('brand-logo', ...$appends);
        return $this;
    }

    public function categories(?string ...$appends): self
    {
        $this->path = $this->concatenate('category-images', ...$appends);
        return $this;
    }

    public function guides(?string ...$appends): self
    {
        $this->path = $this->concatenate('item-guides', ...$appends);
        return $this;
    }

    public function input(?string ...$appends): self
    {
        $this->path = $this->concatenate('common', ...$appends);
        return $this;
    }

    public function items(?string ...$appends): self
    {
        $this->path = $this->concatenate('item-images', ...$appends);
        return $this;
    }

    public function schemes(?string ...$appends): self
    {
        $this->path = $this->concatenate('scheme-images', ...$appends);
        return $this;
    }

    public function public(bool $public = true): self
    {
        $this->public = $public;
        return $this;
    }

    public function __get(string $var): string
    {
        $this->$var();
        return $this->__toString();
    }

    public function __toString(): string
    {
        return $this->public ? public_path($this->path) : $this->path;
    }

    private function concatenate(?string ...$paths): string
    {
        return implode('/', $paths);
    }
}
