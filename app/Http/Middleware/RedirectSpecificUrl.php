<?php

namespace App\Http\Middleware;

use Closure;

class RedirectSpecificUrl
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $currentPath = $request->path();

        if ($currentPath === 'video/4812561003026') {
            return redirect()->to('https://skiper.by/produktsiya/19629/nasosy-drenazhno-fekalnye');
        } else if ($currentPath === 'video/4812561001060' || $currentPath === 'video/4812561001077') {
            return redirect()->to('https://katana.by/');
        } else if ($currentPath === 'video/4812561020955') {
            return redirect()->to('https://skiper.by/');
        }
        return $next($request);
    }
}
