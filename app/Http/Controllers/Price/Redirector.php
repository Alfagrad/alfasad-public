<?php

namespace App\Http\Controllers\Price;

use App\Models\User;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class Redirector extends Controller
{
    public function __invoke(string $loginToken): View
    {
        $route = route('price.direct', $loginToken);
        return view('price.redirector', compact('route'));
    }
}
