<?php

namespace App\Http\Middleware;

use Closure;

class CheckEmployee
{
    public function handle($request, Closure $next)
    {
        if (! $request->user() || ! $request->user()->isEmployee()) {
            return redirect()->route('login.get');
        }

        return $next($request);
    }
}
