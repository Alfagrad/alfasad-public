<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\View;

class RefreshController extends Controller
{

    public function view(Request $request, string $view): View
    {
        $data = $request->all();
        $data['attributes'] = app(ComponentAttributeBag::class);
        return view($view, $data);
    }
}
