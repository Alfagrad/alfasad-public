<?php

namespace App\Http\Controllers\Api_1c8;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProxyController extends BaseController
{
    public function forward(Request $request)
    {
        return Http::withHeaders(
            $this->forwardHeaders($request),
        )->withBody(
            $request->getContent(),
            $request->header('Content-Type', 'application/json')
        )->send(
            $request->method(),
            'http://VATS_A1:xXXXx@93.125.106.243/UT/hs/vats/dev'
        );
    }

    private function forwardHeaders(Request $request): array
    {
        return collect($request->headers->all())
            ->except([
                'host',
                'content-length',
            ])
            ->map(fn ($v) => $v[0])
            ->toArray();
    }
}
