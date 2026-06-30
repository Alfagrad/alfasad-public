<?php

namespace App\Logging\Interfaces;

interface Loggable
{
    public function __invoke(string $log): void;
}
