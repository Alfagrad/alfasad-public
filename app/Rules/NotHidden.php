<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotHidden implements ValidationRule
{

    public function __construct(public string $table, public string $primary)
    {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        (new Column($this->table, $this->primary, ['is_hide' => [null, 0]],  'Данное :attribute недоступно для выбора'))->validate(...func_get_args());
    }
}
