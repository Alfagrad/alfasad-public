<?php

namespace App\Support\ValueObjects;

use Stringable;

class DimensionValueObject implements Stringable
{
    public function __construct(
        public readonly ?float $depth,
        public readonly ?float $width,
        public readonly ?float $height
    ) {}

    public function exists(): bool
    {
        return $this->depth && $this->width && $this->height;
    }

    public function __toString(): string
    {
        return $this->exists()
            ? sprintf('%g X %g X %g мм', $this->depth, $this->width, $this->height)
            : '';
    }
}
