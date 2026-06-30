<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class Agreement extends Component
{

    #[On('agreement-updated')]
    public function render(): View
    {
        return view('livewire.agreement');
    }
}
