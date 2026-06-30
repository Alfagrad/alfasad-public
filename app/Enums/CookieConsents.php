<?php

namespace App\Enums;

enum CookieConsents: string
{
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Pending = 'pending';

    public function translate(): string
    {
        return match ($this) {
            self::Accepted => 'Принят',
            self::Rejected => 'Отклонен',
            self::Pending => 'Не выбран'
        };
    }

    public function accepted(): bool
    {
        return $this === self::Accepted;
    }

    public function pending(): bool
    {
        return $this === self::Pending;
    }

    public function rejected(): bool
    {
        return $this === self::Rejected;
    }
}
