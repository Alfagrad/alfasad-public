<?php

namespace App\Livewire;

use App\Events\SubscribesChanged;
use App\Services\Unisender;
use Livewire\Component;
use ReflectionClass;
use Illuminate\Support\Facades\Log;

class Subscribes extends Component
{

    public bool $xlsWeekly = false;
    public bool $news = false;
    public bool $newItems = false;
    public bool $copyOrder = false;


    public function mount(): void
    {
        $subscribes = profile()->subscribe;
        if (!$subscribes) {
            return;
        }
        $this->xlsWeekly = $subscribes->xls_weekly;
        $this->news = $subscribes->news;
        $this->newItems = $subscribes->new_items;
        $this->copyOrder = $subscribes->copy_order;
    }

    public function store(): void
    {
        $profile = profile();

        \Log::info('Профиль для события SubscribesChanged', ['profile' => $profile]);

        $profile->subscribe()->updateOrCreate([
            'profile_id' => $profile->id
        ], [
            'xls_weekly' => $this->xlsWeekly,
            'news' => $this->news,
            'new_items' => $this->newItems,
            'copy_order' => $this->copyOrder
        ]);

        event(new SubscribesChanged($profile));
        $this->dispatch('messages-success', 'Подписки успешно обновлены');
    }



    public function render()
    {
        return view('livewire.subscribes');
    }
}
