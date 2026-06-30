<?php

namespace App\Enums;

enum Agreements: string
{
    case Service = 'c32dd338-1e86-11f0-bdec-000c29350c64';
    case ClientService = '05e38bf4-adbf-11f0-beba-000c29350c64';

    public static function clientService(): array
    {
        return [
            self::ClientService->value,
        ];
    }

    public static function service(): array
    {
        return [
            self::Service->value,
        ];
    }
}
