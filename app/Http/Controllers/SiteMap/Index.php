<?php

namespace App\Http\Controllers\SiteMap;

use App\Http\Controllers\Controller;
use App\Models\Category;

class Index extends Controller
{
    public function __invoke()
    {
        $cats = Category::notHidden()
            ->orderBy('name')
            ->get();
        return view('site_map.index', ['cats' => $cats]);
    }
}
