<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class Column implements ValidationRule
{

    /**
     * $conditions = ['column' => 'value']
     */
    public function __construct(public string $table, public string $primary, public array $conditions, public string $message = 'Поле :attribute не соответствует условиям')
    {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = DB::table($this->table)->where($this->primary, $value);
        foreach ($this->conditions as $column => $value) {
            $query->where(fn ($query) => $this->builder($query, $column, $value));
        }
        // dd($query->toRawSql());
        if (!$query->exists()) {
            $fail($this->message);
        }
    }

    public function builder(Builder $builder, string $column, array|float|int|null|string $value): Builder
    {
        is_array($value)
            ? $builder->whereIn($column, $value)
            : $builder->where($column, $value);

        if (is_null($value) || (is_array($value) && in_array(null, $value, true))) {
            $builder->orWhereNull($column);
        }
        return $builder;
    }
}
