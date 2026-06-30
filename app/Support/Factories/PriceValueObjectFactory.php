<?php

namespace App\Support\Factories;

use App\Models\Discount as ModelsDiscount;
use App\Models\Item;
use App\Support\DTOs\PriceValueObjectFactoryDTO;
use App\Support\Pipes\Prices\Discount;
use App\Support\Pipes\Prices\NDS;
use App\Support\ValueObjects\PriceValueObject;

class PriceValueObjectFactory
{
    public static function make(PriceValueObjectFactoryDTO $dto): PriceValueObject
    {
        $pipes =  match ($dto->key) {
            'price_opt_undiscounted',
            'price_opt_d' => function (float $value) use ($dto): float {
                $value = NDS::handle($value);
                return $value;
            },
            'price_opt' => function (float $value) use ($dto): float {
                $value = Discount::handle($value, self::discount($dto)->ratio, true);
                $value = NDS::handle($value);
                return $value;
            },
            'price_opt_discounted' => function (float $value) use ($dto): float {
                $value = Discount::handle($value, self::discount($dto)->ratio, true);
                return $value;
            },
            'price_mr' => function (float $value) use ($dto): float {
                $discount = self::discount($dto);
                $value = Discount::handle($value, $discount->ratio, $discount->apply_to_mrc);
                return $value;
            },
            default => function (float $value): float {
                return $value;
            }
        };

        $value = $pipes((float)$dto->value);

        return new PriceValueObject($value);
    }

    public static function byDiscount(Item $item, ModelsDiscount $discount): PriceValueObject
    {
        $dto = new PriceValueObjectFactoryDTO(
            $item,
            'price_opt_discounted',
            $item->price_opt_undiscounted->price(),
            [],
            $discount
        );

        $valueObject = PriceValueObjectFactory::make($dto);
        return $valueObject;
    }

    private static function discount(PriceValueObjectFactoryDTO $dto): ModelsDiscount
    {
        return $dto->discount ?? $dto->item->discount->suitable();
    }
}
