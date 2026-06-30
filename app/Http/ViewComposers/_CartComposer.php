<?php

namespace App\Http\ViewComposers;

use App\Actions\IsItemOrderLessMin;
use App\Models\Cart;
use Illuminate\View\View;

class CartComposer
{

    public $carts;

    public function __construct()
    {
        $this->setCarts();
    }

    public function compose(View $view): View
    {

        return $view->with(['carts' => $this->carts]);
    }

    private function setCarts(): void
    {
        $profile = profile();
        $this->carts = $profile->carts;
        if ($profile->exists && $this->carts->count() <= 0) {
            $profile->carts()->create();
        }
        return;
    }
}
