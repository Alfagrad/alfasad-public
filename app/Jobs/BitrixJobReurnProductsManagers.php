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

class BitrixJobReurnProductsManagers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $partner;
    private string $message;

    public function __construct($partner)
    {
        $this->partner = $partner;
    }

    public function handle(): void
    {
        if (!$this->partner || !$this->partner->staff_uuid) {
            return;
        }

        
        $manager = Staff::with('assistant')->where('uuid', $this->partner->staff_uuid)->first();
        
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
        
        $this->message = "Клиент {$this->partner->name} отправил заявку на возврат товаров." . PHP_EOL;

        if (!empty($bitrixIds)) {
            app(RequestToBitrix::class)($bitrixIds, $this->message);
        }
    }
}
