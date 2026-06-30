<?php

namespace App\Http\ViewComposers;

use App\Actions\ItemAmountString;
use Illuminate\View\View;

class ItemAmountStringComposer
{
    public function compose(View $view)
    {

        $itemAmountString = app(ItemAmountString::class);

        return $view->with(
            compact('itemAmountString')
        );
    }
}
