<?php

namespace App\Http\ViewComposers;

use App\Models\ProfilePriceSetting;
use Illuminate\View\View;

class PriceSettingsComposer
{

    public function compose(View $view): View
    {
        return $view->with([
            'settings' => profile()->price_settings,
            'profile' => profile(),
        ]);
    }
}
