<?php

namespace App\Http\Middleware;

use App\Enums\Agreements;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgreementDefaultMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->profile;

        if ($profile && !$profile->agreement_uuid) {
            $profile->agreement_uuid = match (true) {
                app('isService') => Agreements::Service->value,
                default => null
            };
            $profile->save();
        }

        return $next($request);
    }
}
