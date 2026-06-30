<?php

namespace App\Livewire\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\View\View;

trait CanView
{

    public function canView(string $view, Model|null|string $model, string $action = 'viewAny'): View
    {
        return user()->isCan($action, $model)
            ? view($view)
            : view('components.empty');
    }
}
