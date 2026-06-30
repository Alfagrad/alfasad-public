<?php

namespace App\Http\Controllers\CookieConsent;

use Illuminate\Routing\Controller;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\View;

class Refresh extends Controller
{

    public function __invoke(): View
    {
        $attributes = app(ComponentAttributeBag::class);
        return view('components.profile.cookie-consent', compact('attributes'));
    }
}
