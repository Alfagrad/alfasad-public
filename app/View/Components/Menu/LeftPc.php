<?php

namespace App\View\Components\Menu;

use Closure;
use Illuminate\Contracts\View\View;

class LeftPc extends LeftBase
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.menu.left-pc');
    }

    public function isActive(): bool
    {
        return false;
        // ($category->id_1c ?? 0) == $c->id_1c
    }
}
