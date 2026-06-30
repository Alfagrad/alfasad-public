<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;

class CompetitorComposer
{
    public function compose(View $view): View
    {
        $email = user()?->email ?? '';
        $method = (str($email)->endsWith('alfagrad.com')) ? 'info' : 'error';
        logger()->channel('competitors')->{$method}($email);
        return $view;
    }
}
