<?php

namespace App\Builders;

/**
 * @method self news(?string $path = null)
 * @method self reviews(?string $path = null)
 */

class MarketingBuilder extends StorageBuilder
{

    protected string $disk = 'marketing';
    protected string $path = '';

    public function disk(): string
    {
        return $this->disk;
    }

    public function __call(string $method, array $args): self
    {
        array_unshift($args, $method);
        $this->path = implode(DIRECTORY_SEPARATOR, array_filter($args));
        return $this;
    }

    public function __toString(): string
    {
        return $this->path;
    }
}
