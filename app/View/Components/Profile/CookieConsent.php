<?php

namespace App\View\Components\Profile;

use App\Enums\CookieConsents;
use App\Models\CookieConsent as ModelsCookieConsent;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CookieConsent extends Component
{

    public ModelsCookieConsent $consent;

    public function __construct()
    {
        $this->consent = cookieConsentManager()->consent;
    }

    public function render(): View|Closure|string
    {
        return view('components.profile.cookie-consent');
    }
}
