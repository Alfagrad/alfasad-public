<?php

namespace App\Comparators;

use App\Comparators\Base\Composite;
use Illuminate\Database\Eloquent\Model;

/**
 * @property Model $comparators Модель
 * @property string $comparators Поле для проверки
 */

class Truth extends Composite
{

    /**
     * Item field is true
     *
     * @param string $field
     * @return boolean
     */
    public function compare(mixed $field = null): bool
    {
        return match (true) {
            $this->comparators[0] instanceof Model => (bool)$this->comparators[0]->{$this->comparators[1]},
            default => false
        };
    }
}
