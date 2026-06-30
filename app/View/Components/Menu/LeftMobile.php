<?php

namespace App\View\Components\Menu;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\View\View;

class LeftMobile extends LeftBase
{
    public function __construct() {}

    public function render(): View|Closure|string
    {
        return view('components.menu.left-mobile');
    }
}
