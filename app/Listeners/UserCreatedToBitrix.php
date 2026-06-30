<?php

namespace App\Listeners;

use App\Actions\RequestToBitrix;
use App\Enums\Bitrix;
use App\Events\UserCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UserCreatedToBitrix extends Listener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserCreated $event): void
    {
        $profile = $event->profile;

        $data = [
            'Зарегистрирован новый ' . $profile->role,
            'Имя: ' . $profile->name,
            'Почта: ' . $profile->email,
            'Компания: ' . $profile->company_name,
            'УНП: ' . $profile->unp,
            'Телефон: ' . $profile->contact_phone,
        ];

        $bitrixIds = [
            Bitrix::Semchenko->value,
            Bitrix::Francuzov->value,
            Bitrix::Haritonenko->value,
        ];

        app(RequestToBitrix::class)($bitrixIds, $data);
    }
}
