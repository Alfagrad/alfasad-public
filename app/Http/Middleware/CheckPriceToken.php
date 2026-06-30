<?php

namespace App\Http\Middleware;

use App\Helpers\XMLHelper;
use App\Models\Profile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckPriceToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if (
        //     !$request->has('token') ||
        //     !($profile = Profile::where('direct_token', $request->get('token'))->first()) ||
        //     !$profile->isAvailable() ||
        //     ($request->route()->getName() == 'direct.price' && !$profile->direct_permission)
        // ) {
        //     abort(401);
        // }

        if ($request->route()->getName() == 'direct.price.zoomas') {
            $request->merge(['zoomas' => 1]);
        }

        return $next($request);
    }
}
