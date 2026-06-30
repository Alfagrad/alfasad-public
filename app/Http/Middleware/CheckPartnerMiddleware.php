<?php

namespace App\Http\Middleware;

use App\Jobs\BitrixJobEmptyPartner;
use App\Jobs\BitrixJobCartManagers;
use App\Objects\Bitrix\EmptyPartner;
use Closure;

class CheckPartnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $user = $request->user();
         $date = session()->get('lastEmptyPartnerJobDispatched');
         if ($user && !$user->profile?->partner && (!$date || !$date->isToday())) {
             BitrixJobEmptyPartner::dispatch(new EmptyPartner($user));
             session()->put('lastEmptyPartnerJobDispatched', now()->today());
         }

        return $next($request);
    }
}
