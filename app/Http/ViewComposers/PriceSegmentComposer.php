<?php

namespace App\Http\ViewComposers;

use App\Enums\PriceSegmentPartner;
use App\Models\SegmentPartner;
use Illuminate\View\View;

class PriceSegmentComposer
{
    public function compose(View $view)
    {
        $segments = SegmentPartner::whereIn('uuid', PriceSegmentPartner::cases())->get();
        return $view->with(compact('segments'));
    }
}
