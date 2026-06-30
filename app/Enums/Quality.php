<?php

namespace App\Enums;

enum Quality: string
{

    case New = 'Новый';
    case Cheap = 'ОграниченноГоден';
    case Waste = 'НеГоден';
}
