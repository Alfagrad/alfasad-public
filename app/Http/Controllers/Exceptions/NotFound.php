<?php

namespace App\Http\Controllers\Exceptions;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class NotFound  extends Controller
{

    public function __invoke(): View
    {
        return view('exceptions.not-found');
    }
}
