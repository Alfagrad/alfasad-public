<?php

namespace App\Http\Controllers\CookieConsent;

use App\Http\Requests\CookieConsentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class Store extends Base
{
    public function __invoke(CookieConsentRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        match ($validated['target'] ?? 0) {
            '1' => cookieConsentManager()->accept(),
            default => cookieConsentManager()->reject()
        };

        return $this->result();
    }
}
