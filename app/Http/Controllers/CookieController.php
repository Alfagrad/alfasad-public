<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CookieController extends Controller
{
    public function index(): View
    {
        return view('profile.cookie-documents');
    }
}
