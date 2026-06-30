<?php

namespace App\Enums;

enum TypesPrice: string
{
    case A = '0500d007-a672-11ef-bd39-000c29350c64';
    case B = '1e5a9369-a672-11ef-bd39-000c29350c64';
    case C = '3420ce03-a672-11ef-bd39-000c29350c64';
    case D = '27bb1c97-483d-11ec-9b82-005056a0b35f';
    case MRC = '7305c6fc-58d0-11ec-9b82-005056a0b35f';
    case Min = 'f8e58fd5-e4de-11ed-94ea-000c2964dab3';

    public static function default(): self
    {
        return self::D;
    }
}
