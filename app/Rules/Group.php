<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

abstract class Group implements ValidationRule
{

    protected array|string $rules = [];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $rules = is_string($this->rules)
            ? explode('|', $this->rules)
            : $this->rules;

        validator([$attribute => $value], [
            $attribute => $rules,
        ])->validate();
    }
}
