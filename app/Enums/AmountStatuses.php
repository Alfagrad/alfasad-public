<?php

namespace App\Enums;

enum AmountStatuses
{
    case Lot;
    case Mid;
    case Few;
    case Expected;
    case None;

    public function title(): string
    {
        return match ($this) {
            self::None,
            self::Expected => 'Ожидаем поступление',
            default => 'Доступно'
        };
    }

    public function styles(): string
    {
        return match ($this) {
            AmountStatuses::Lot => 'icon-yes verylot',
            AmountStatuses::Mid => 'icon-yes lot',
            AmountStatuses::Few => 'icon-yes',
            default => ''
        };
    }
}
