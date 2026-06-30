<?php

namespace App\Actions;

class PasswordGenerator
{

    public function __invoke(int $lenght = 8): string
    {
        return str()->random($lenght);
    }
}
