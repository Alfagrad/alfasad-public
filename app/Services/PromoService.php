<?php

namespace App\Services;

use App\Enums\Promo;

class PromoService
{
    public function getPromoCounts(): array
    {
        $counts = [];

        foreach (Promo::cases() as $promo) {
            $handlerClass = $promo->handler();
            $handler = app($handlerClass);

            if (!is_callable($handler)) {
                $counts[$promo->value] = 0;
                continue;
            }

            $counts[$promo->value] = $handler->count();
            continue;

            $categories = $handler();

            $count = 0;
            foreach ($categories as $category) {
                $count += $category->items->count();
            }

            $counts[$promo->value] = $count;
        }

        return $counts;
    }
}
