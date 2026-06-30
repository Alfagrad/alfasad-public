<?php

namespace App\Models\Traits;

trait CanCall
{
    public function __call(string $method, array $args = []): mixed
    {
        $class = '\App\Models\Mutators\Item\Handlers\\' . str($method)->studly();
        if (class_exists($class) && method_exists($class, 'handle')) {
            return $class::handle($this->item, ...$args);
        }
        return null;
    }
}
