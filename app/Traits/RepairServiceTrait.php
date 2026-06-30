<?php

namespace App\Traits;

use App\Models\Repair;

trait RepairServiceTrait
{
    public function getCurrentRepairServiceStatus(Repair $repair): string
    {
        $st = $repair->state;
        $ret = $repair->return_item;

        if ($st == 1 && $ret == 0) {
            $state = 'В работе';
        } elseif ($st == 2 && $ret == 0) {

            if ($repair->shipment_date != '0000-00-00') {
                // прибавляем 1 день к дате
                $shipment_date = date('d.m.Y', strtotime($repair->shipment_date . '+ 1 days'));
                $state = "Отремонтирован. Ожидаемая дата доставки в пункт выдачи {$shipment_date}.";
            } else {
                $state = 'Отремонтирован и готов к выдаче';
            }
        } elseif ($st == 3 && $ret == 0) {

            // если shipment_date - не нулевой
            if ($repair->shipment_date != '0000-00-00') {
                // прибавляем 1 день к дате
                $shipment_date = date('d.m.Y', strtotime($repair->shipment_date . '+ 1 days'));
                $state = "Отремонтирован. Ожидаемая дата доставки в пункт выдачи {$shipment_date}";
            } else {
                $state = 'Выдан';

                if ($repair->check_date != '0000-00-00') {
                    $check_date = date('d.m.Y', strtotime($repair->check_date));
                    $state .= " {$check_date}";
                }
            }
            $state .= '.';
        } elseif ($ret == 1) {

            if (\Auth::user()) {
                $state = 'Возврат денежных средств. За информацией обратитесь к продавцу.';
            } else {
                $state = 'Возврат товара. Обратитесь к продавцу';
            }
        } elseif ($ret == 2) {

            if (\Auth::user()) {
                $state = 'Возврат товара: замена на новое изделие. За информацией обратитесь к продавцу.';
            } else {
                $state = 'Возврат товара. Обратитесь к продавцу. За информацией обратитесь к продавцу.';
            }
        } else {
            $state = 'Не определен';
        }

        return $state;
    }
}