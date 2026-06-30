<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;

class CatalogueComposer
{
    public function compose(View $view)
    {

        $isClient = profile()->role->isClient();
        $isCanBuy = app('isCanBuy');

        $cols = [
            'opt' => $isCanBuy && (!isset($_COOKIE['opt_state']) || $_COOKIE['opt_state'] == 1) ? 1 : 0,
            'markup' => $isClient && (!isset($_COOKIE['purcent_state']) || $_COOKIE['purcent_state']) == 1 ? 1 : 0,
            'mrc' => $isCanBuy && (!isset($_COOKIE['mr_state']) || $_COOKIE['mr_state'] == 1) ? 1 : 0
        ];

        $status = implode('', $cols);

        $cols['status'] = $status;

        $isAuth = auth()->check();

        return $view->with(compact('cols', 'isAuth'));
    }
}
