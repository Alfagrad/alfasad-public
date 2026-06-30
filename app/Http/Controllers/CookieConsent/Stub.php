<?php

namespace App\Http\Controllers\CookieConsent;

use Illuminate\View\View;

class Stub extends Base
{

    public function __invoke(string $path): View
    {
        return view(
            cookieConsentManager()->accepted()
                ? $path
                : 'components.profile.cookie-consent-declined-stub'
        );
    }
}
