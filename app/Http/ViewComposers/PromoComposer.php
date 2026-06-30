<?php

namespace App\Http\ViewComposers;

use App\Enums\Promo;
use App\Services\PromoService;
use Illuminate\View\View;

class PromoComposer
{
    public function __construct(protected PromoService $promoService) {}

    public function compose(View $view): View
    {

        return $view->with([
            'promo' => Promo::class,
        ]);
    }
}
