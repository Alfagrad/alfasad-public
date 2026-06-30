<?php

namespace App\Objects\Bitrix;

use App\Enums\Bitrix;
use App\Models\User;
use App\Objects\Bitrix\Interfaces\Bitrixable;

class EmptyPartner implements Bitrixable
{

    /**
     * @param User $user
     * @return array
     */
    public function __construct(protected mixed $user = null) {}

    public function content(): array
    {
        $user = $this->user->toArray();
        return [
            'Пользователь без партнера: ' . $user['email'],
        ];
    }

    public function ids(): array
    {
        return [
            Bitrix::Semchenko->value,
            Bitrix::Francuzov->value,
            Bitrix::Haritonenko->value,
        ];
    }
}
