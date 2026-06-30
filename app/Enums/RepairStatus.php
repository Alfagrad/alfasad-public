<?php

namespace App\Enums;

use App\Models\Repair;

enum RepairStatus: int
{
    case RECIVED_SERVICE_ORDER = 1;
    case DIAGNOSTIC_SERVICE_ORDER = 2;
    case COORDINATION_SERVICE_ORDER = 3;
    case COORDINATED_SERVICE_ORDER = 4;
    case IN_WORK_SERVICE_ORDER = 5;
    case DONE_SERVICE_ORDER = 6;
    case ISSUED_SERVICE_ORDER = 7;

    public function getLabel(): string
    {
        return match ($this) {
            self::RECIVED_SERVICE_ORDER => 'Поступила заявка',
            self::DIAGNOSTIC_SERVICE_ORDER => 'Диагностика',
            self::COORDINATION_SERVICE_ORDER => 'На согласовании',
            self::COORDINATED_SERVICE_ORDER => 'Согласован',
            self::IN_WORK_SERVICE_ORDER => 'В работе',
            self::DONE_SERVICE_ORDER => 'Готов',
            self::ISSUED_SERVICE_ORDER => 'Выдан',
        };
    }
}