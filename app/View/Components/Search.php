<?php

namespace App\View\Components;

use App\Enums\Searches;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Search extends Component
{

    public string $activeType;
    public array $searches;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->activeType = Searches::fromRequest(request())->value;
        $this->searches = Searches::cases();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.search');
    }
}
