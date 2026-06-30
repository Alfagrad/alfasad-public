<?php

namespace App\Jobs;

use App\Actions\RequestToBitrix;
use App\Models\Staff;
use App\Models\User;
use App\Objects\Bitrix\Interfaces\Bitrixable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BitrixJobCartManagers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $userId;
    private string $message;

    public function __construct(int $userId, string $message)
    {
        $this->userId = $userId;
        $this->message = $message;
    }

    public function handle(): void
    {
        $user = User::with('profile.partner')->find($this->userId);

        if (!$user) {
            return;
        }

        $partner = $user->profile?->partner;

        if (!$partner || !$partner->staff_uuid) {
            return;
        }

        $manager = Staff::with('assistant')->where('uuid', $partner->staff_uuid)->first();

        if (!$manager) {
            return;
        }

        $bitrixIds = [];

        if (!empty($manager->bitrix)) {
            $bitrixIds[] = $manager->bitrix;
        }

        if ($manager->assistant && !empty($manager->assistant->bitrix)) {
            $bitrixIds[] = $manager->assistant->bitrix;
        }


        if (!empty($bitrixIds)) {
            app(RequestToBitrix::class)($bitrixIds, $this->message);
        }
    }
}
