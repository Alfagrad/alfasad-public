<?php

namespace App\View\Components;

use App\Repositories\PartnerRepository;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class Addresses extends Component
{
    public Collection $addresses;

    public function __construct()
    {
        $this->addresses = app(PartnerRepository::class)->addresses(app(PartnerRepository::class)->partners());
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.addresses');
    }
}
