<?php

namespace App\Models\Renders;

use Illuminate\Support\Str;

class Render
{

    public function __get(string $name)
    {
        $name = Str::camel($name);
        if (method_exists($this, $name)) {
            return $this->$name();
        }
    }
}
