<?php

namespace App\Support\DTOs\Traits;

use ReflectionClass;

trait CanCopyWith
{
    protected function copyWith(array $overrides): static
    {
        $ref = new ReflectionClass($this);
        $args = [];

        foreach ($ref->getConstructor()->getParameters() as $param) {
            $name = $param->getName();
            $args[] = $overrides[$name] ?? $this->$name;
        }

        return $ref->newInstanceArgs($args);
    }
}
