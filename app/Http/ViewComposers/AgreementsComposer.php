<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;

class AgreementsComposer
{

    public function compose(View $view): View
    {
        return $view->with(['agreements' => profile()->agreements->sortBy('name', SORT_NATURAL)]);
    }
}
