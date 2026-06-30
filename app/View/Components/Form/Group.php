<?php

namespace App\View\Components\Form;

use App\View\Components\Traits\HasFilter;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Group extends Component
{

    use HasFilter;

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.group');
    }
}
