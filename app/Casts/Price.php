<?php

namespace App\Casts;

use App\Support\DTOs\PriceValueObjectDTO;
use App\Support\DTOs\PriceValueObjectFactoryDTO;
use App\Support\Factories\PriceValueObjectFactory;
use App\Support\ValueObjects\Prices\MrVO;
use App\Support\ValueObjects\Prices\OptVO;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class Price implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return PriceValueObjectFactory::make(new PriceValueObjectFactoryDTO(...func_get_args()));
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return $value;
    }
}
