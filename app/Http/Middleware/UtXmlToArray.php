<?php

namespace App\Http\Middleware;

use App\Helpers\XMLHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UtXmlToArray
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, null|string $key = null): Response
    {
        $xmlHelper = app(XMLHelper::class);
        $xml = $xmlHelper->get_xml($request, true);
        $xml = data_get($xml, $key, []);
        abort_if(count($xml) <= 0, 200, 'Нет данных');

        $request->xml = $xml;

        return $next($request);
    }
}
