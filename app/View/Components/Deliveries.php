<?php

namespace App\View\Components;

use App\Models\Delivery;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class Deliveries extends Component
{
    public Collection $deliveries;

    public function __construct()
    {
        $this->deliveries = Delivery::get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.deliveries');
    }
}
