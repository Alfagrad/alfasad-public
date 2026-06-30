<?php

namespace App\Models\Adaptors\Values;

class ClearFloat implements Valuable
{

    public function __invoke(mixed $value, mixed $default = null): string
    {
        $value = is_string($value) ? $value : '';
        $pattern = '/[^-+.,\d]/';
        $replaced = preg_replace($pattern, '', $value);
        $replaced = str_contains($replaced, '.')
            ? str_replace(',', '', $replaced)
            : str_replace(',', '.', $replaced);
        if (empty($replaced)) {
            $replaced = '0';
        }
        return $replaced;
    }
}
