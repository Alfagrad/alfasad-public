<?php

namespace App\Models\Helpers;

use Illuminate\Database\Eloquent\Casts\Attribute;

class AttributeExtended extends Attribute
{

    public array $callbacks = [];

    public function __construct(callable $get = null, callable $set = null, array $callbacks = [])
    {
        parent::__construct($get, $set);
        $this->callbacks = $callbacks;
    }

    public static function make(callable $get = null, array|callable $set = null, array $callbacks = []): static
    {
        if (is_array($set)) {
            $callbacks = $set;
            $set = null;
        }
        return new static($get, $set, $callbacks);
    }

    public function __call(string $method, array $args = [])
    {
        return call_user_func($this->callbacks[$method], ...array_merge([call_user_func($this->get)], $args));
    }
}
