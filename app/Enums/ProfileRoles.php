<?php

namespace App\Enums;

enum ProfileRoles: string
{
    case Client = 'Клиент';
    case ClientService = 'Клиент / Сервис';
    case Guest = 'Гость';
    case Service = 'Сервис';

    public static function default(): self
    {
        return self::Client;
    }
}
