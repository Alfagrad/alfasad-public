<?php

namespace App\Http\Middleware;

use App\Http\Controllers\HomeController;
use Closure;

class AddCacheControlHeader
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
        $response = $next($request);
        $response->header('Cache-Control', 'max-age=1'); // Устанавливаем заголовок Cache-Control для всех ответов
        return $response;

        return $next($request);
    }
}
