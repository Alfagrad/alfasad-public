<?php

namespace App\Rules;

class Password extends Group
{

    protected array|string $rules = ['required', 'min:6'];
}
