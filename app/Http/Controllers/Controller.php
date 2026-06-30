<?php

namespace App\Http\Controllers;

use App\Repositories\MenuSiteRepository;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public $options;

    public function __construct(Request $request)
    {
        $menu = app(MenuSiteRepository::class)->all();

        $v = [
            'menu' => $menu,
        ];

        View::share($v);
    }
}
