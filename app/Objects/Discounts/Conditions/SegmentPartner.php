<?php

namespace App\Objects\Discounts\Conditions;

use App\Models\DiscountCondition;
use App\Models\SegmentPartner as ModelsSegmentPartner;
use Illuminate\Support\Collection;

class SegmentPartner extends Condition implements Conditionable
{

    public function __invoke(mixed $comparable, ?DiscountCondition $condition): bool
    {

        /* Если условия на вхождени в сегмент нет */
        if (is_null($condition)) {
            return true;
        }

        /* Если не переданы сегменты в коллекции*/
        if (!($comparable instanceof Collection)) {
            return false;
        }

        /* Проверка на вхождение в сегмент */
        return $comparable->filter(
            fn(ModelsSegmentPartner $segment): bool => $segment->pivot?->segment_partner_uuid === $condition->{$this->dbKey()}
        )
            ->count() > 0;
    }

    public function dbKey(): string
    {
        return 'segment_partner_uuid';
    }

    public function utKey(): string
    {
        return 'Вхождение клиента в сегмент';
    }
}
