<?php

namespace App\View\Components\Traits;

trait HasFilter
{
    /**
     * Возвращает классы начинающиеся с ... 
     *
     * @param array $keys
     * @return string|null
     */
    public function filter(array $keys = []): ?string
    {
        $classes = str($this->attributes?->get('class') ?? '')
            ->explode(' ')
            ->filter(fn(string $class): bool => str($class)->startsWith($keys))
            ->implode(' ');

        return $classes;
    }
}
