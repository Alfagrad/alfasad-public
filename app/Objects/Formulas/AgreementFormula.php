<?php

namespace App\Objects\Formulas;

use App\Models\Agreement;
use App\Models\Item;
use App\Objects\Formulas\Interfaces\Formulable;
use App\Objects\Formulas\Interfaces\Priceable;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AgreementFormula implements Formulable, Priceable
{

    protected ?Pivot $itemPivot = null;
    protected ?Pivot $priceGroupPivot = null;

    public function __construct(protected ?Agreement $agreement, protected Item $item)
    {
        /** Получаем связь соглашения с товаров */
        $this->itemPivot = $this->agreement?->items->where('uuid', $item->uuid)->first()?->pivot;

        /** Получаем связь соглашения с ценовой группо товара */
        $this->priceGroupPivot = $this->agreement?->price_groups->where('uuid', $item->price_group_uuid)->first()?->pivot;
    }

    /**
     * Процент скидки на товар по соглашению
     *
     * @return float
     */
    public function formula(): float
    {
        return $this->itemPivot?->formula ?? $this->priceGroupPivot?->formula ?? $this->agreement->formula ?? 0;
    }

    /**
     * Абсолютная цена на товар по соглашению
     *
     * @return float
     */
    public function price(): float
    {
        return $this->itemPivot?->price ?? 0;
    }
}
