<?php

namespace App\Jobs;

use App\Actions\RequestToUT;
use App\Models\Profile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendSubscriptionDataToServer implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Profile $profile;

    public function __construct(Profile $profile)
    {
        $this->profile = $profile;
    }

    public function handle(): void
    {
        Log::debug('🔥 Отправка подписок на сервер для пользователя: ' . $this->profile->email);

        // Формируем XML
        $xml = "<?xml version='1.0' encoding='utf-8'?>\n<data version='1.0'>\n";
        $xml .= "<type>user</type>\n";
        $xml .= "<user_email>" . $this->profile->email . "</user_email>\n";
        $xml .= "<price>" . intval($this->profile->subscribe->xls_weekly) . "</price>\n";
        $xml .= "<news>" . intval($this->profile->subscribe->news) . "</news>\n";
        $xml .= "<receipt>" . intval($this->profile->subscribe->new_items) . "</receipt>\n";
        $xml .= "<order>" . intval($this->profile->subscribe->copy_order) . "</order>\n";
        $xml .= "</data>";

        Log::info("📂 Отправка данных на сервер: \n" . $xml);

        $status_code = (new RequestToUT())->__invoke($xml);

        if ($status_code === 200) {
            Log::info("✅ Подписки успешно отправлены на сервер для пользователя: " . $this->profile->email);
        } else {
            Log::error("❌ Ошибка при отправке подписок на сервер для пользователя: " . $this->profile->email);
        }
    }
}
