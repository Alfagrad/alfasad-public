<?php

namespace App\Http\Middleware;

use App\Jobs\YandexUidJob;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class YandexUidMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ddd('');
        if (isProd() && $uid = $_COOKIE['_ym_uid'] ?? null) {
            // logger(['uid' => $uid, 'user_id' => user()?->id]);
            YandexUidJob::dispatch(['uid' => $uid, 'user_id' => $request->user()?->id]);
        }
        return $next($request);
    }
}
