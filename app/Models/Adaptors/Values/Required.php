<?php

namespace App\Models\Adaptors\Values;

class Required implements Checkable
{

    public function __invoke(mixed $data, mixed $checkable, bool $allow = true): bool
    {
        foreach ($checkable as $check) {
            if (empty($data[$check])) {
                return !$allow;
            }
        }
        return $allow;
    }
}
