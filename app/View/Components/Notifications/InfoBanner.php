<?php

namespace App\View\Components\Notifications;

use App\Models\FlashWindow;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Carbon\Carbon;

class InfoBanner extends Component
{
    public $flashWindows;

    public function __construct()
    {
        $now = Carbon::now('Europe/Moscow');

        // Загружаем только is_active = true
        $flashWindows = FlashWindow::where('is_active', true)->get();

        foreach ($flashWindows as $flashWindow) {
            $endTime = $flashWindow->end_at ? Carbon::parse($flashWindow->end_at, 'Europe/Moscow') : null;

            // ❌ Если есть end_at и оно уже наступило — удаляем из списка
            if ($flashWindow->is_timer && $endTime && $now->greaterThanOrEqualTo($endTime)) {
                continue;
            }

            // ⏳ Если is_timer = true, вычисляем оставшееся время
            if ($flashWindow->is_timer && $endTime) {
                $flashWindow->time_left = max($endTime->diffInSeconds($now), 0);
            } else {
                $flashWindow->time_left = null;
            }
        }

        // Оставляем только актуальные уведомления
        $this->flashWindows = $flashWindows;
    }





    public function render()
    {
        return view('components.notifications.info-banner');
    }
}

