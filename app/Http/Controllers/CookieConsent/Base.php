<?php

namespace App\Http\Controllers\CookieConsent;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;

class Base extends Controller
{

    public function result(): RedirectResponse|JsonResponse
    {
        $result = [
            'cookie_consent' => cookieConsentManager()->message(),
        ];
        return request()->ajax() ? response()->json($result) : back()->with($result);
    }
}
