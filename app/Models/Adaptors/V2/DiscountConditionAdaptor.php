<?php

namespace App\Models\Adaptors\V2;

use App\Objects\Discounts\Conditions\OneTimeSalesVolume;
use App\Objects\Discounts\Conditions\SegmentPartner;

class DiscountConditionAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $conditions): array
    {
        $conditions = collect($conditions)->groupBy('type');

        /* Готовим условия */
        $segmentPartner = new SegmentPartner;
        $oneTimeSalesVolume = new OneTimeSalesVolume;

        $prepared = [];

        if ($conditions->has($oneTimeSalesVolume->utKey())) {
            /* Получаем */
            $oneTimeSalesVolumeConditions = $conditions->get($oneTimeSalesVolume->utKey());

            /* Преобразуем в вид для обработки */
            $oneTimeSalesVolumeConditions = $oneTimeSalesVolume->getHandler()->__invoke($oneTimeSalesVolumeConditions->all());

            /* Преобразуем в вид для БД */
            $oneTimeSalesVolumeConditions = $oneTimeSalesVolume->prepareToDb($oneTimeSalesVolumeConditions);

            $prepared = [$oneTimeSalesVolumeConditions];
        }

        if ($conditions->has($segmentPartner->utKey())) {
            $prepared = [];

            /* Получаем */
            $segmentPartnerConditions = $conditions->get($segmentPartner->utKey());
            foreach ($segmentPartnerConditions as $segmentPartnerCondition) {

                /* Преобразуем в вид для обработки */
                $segmentPartnerCondition = $segmentPartner->getHandler()->__invoke($segmentPartnerCondition);

                /* Преобразуем в вид для БД */
                $segmentPartnerCondition = $segmentPartner->prepareToDb($segmentPartnerCondition);

                /* Соединяем с количеством */
                $prepared[] = array_merge($segmentPartnerCondition, $oneTimeSalesVolumeConditions);
            }
        }

        return $prepared;
    }
}
