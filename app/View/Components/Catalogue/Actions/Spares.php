<?php

namespace App\View\Components\Catalogue\Actions;

use Closure;
use Illuminate\Contracts\View\View;

class Spares extends Catalogue
{

    public function render(): View|Closure|string
    {
        return view('components.catalogue.actions.spares');
    }
}
