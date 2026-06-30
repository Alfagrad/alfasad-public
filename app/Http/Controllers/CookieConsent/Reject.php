<?php

namespace App\Http\Controllers\CookieConsent;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class Reject extends Base
{
    public function __invoke(): RedirectResponse|JsonResponse
    {
        cookieConsentManager()->reject();
        return $this->result();
    }
}
