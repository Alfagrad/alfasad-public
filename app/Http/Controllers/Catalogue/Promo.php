<?php

namespace App\Http\Controllers\Catalogue;

use App\Enums\Promo as EnumsPromo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Promo extends Controller
{
    public function __invoke(Request $request): array
    {
        $promo = $request->segment(2);
        $promo = EnumsPromo::from($promo);
        $data['handler'] = $promo->handler();
        return $data;
    }
}
