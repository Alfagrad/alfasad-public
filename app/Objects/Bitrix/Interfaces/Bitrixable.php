<?php

namespace App\Objects\Bitrix\Interfaces;

interface Bitrixable
{
    public function __construct(mixed $data = null);
    public function content(): array;
    public function ids(): array;
}
