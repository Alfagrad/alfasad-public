<?php

namespace App\Http\Controllers\CookieConsent;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class Accept extends Base
{

    public function __invoke(): RedirectResponse|JsonResponse
    {
        cookieConsentManager()->accept();
        return $this->result();
    }
}
