<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class CheckUtUath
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
        if ($request->header('login') !== config('ut.request_login') || $request->header('password') !== config('ut.request_password')) {

            $response = new Response('Неверный логин или пароль!!!', 401);
            return $response;
        }

        return $next($request);
    }
}
