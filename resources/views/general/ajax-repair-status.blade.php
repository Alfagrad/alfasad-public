<div class="open_service-repare-status_wrapper">
    <div class="info-line">
        <div class="title">Квитанция:</div>
        <div class="info">№ {{ $repair->id_1c }} от {{ date('d.m.Y', strtotime($repair->receipt_date)) }}</div>
    </div>

    <div class="info-line">
        <div class="title">Изделие:</div>
        <div class="info">{{ $repair->name }}</div>
    </div>

    @if ($repair->serial)
        <div class="info-line">
            <div class="title">Серийный номер:</div>
            <div class="info">{{ $repair->serial }}</div>
        </div>
    @endif

    {{-- @if ($repair->repair_type)
        <div class="info-line">
            <div class="title">Вид ремонта:</div>
            <div class="info">{{ $repair->repair_type }}</div>
        </div>
    @endif --}}

    @if ($repair->repair_sum != 0)
        <div class="info-line">
            <div class="title">Стоимость ремонта:</div>
            <div class="info">{{ number_format($repair->repair_sum, 2, '.', '') }} руб. ({{ $repair->paid }})</div>
        </div>
    @endif

    @php
        $st = $repair->state;
        $ret = $repair->return_item;
        if ($st == 1 && $ret == 0) {
            $state = 'В работе';
        } elseif ($st == 2 && $ret == 0) {
            if ($repair->shipment_date != '0000-00-00') {
                // прибавляем 1 день к дате
                // задача - https://alfastok.bitrix24.by/company/personal/user/270/tasks/task/view/71064/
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
                $state = 'Возврат денежных средств';
            } else {
                $state = 'Возврат товара. Обратитесь к продавцу';
            }
        } elseif ($ret == 2) {
            if (\Auth::user()) {
                $state = 'Возврат товара: замена на новое изделие. Обратитесь к продавцу';
            } else {
                $state = 'Возврат товара. Обратитесь к продавцу';
            }
        } else {
            $state = 'Не определен';
        }
    @endphp

    <div class="info-line">
        <div class="title">Статус ремонта:</div>
        <div class="info">{{ $repair->state_id ? $repair->status : $state }}</div>
    </div>

    @if ($repair->comment)
        <div class="info-line">
            <div class="title">Комментарий:</div>
            <div class="info">{{ $repair->comment }}</div>
        </div>
    @endif

    @if ($repair->works)
        <div class="info-line">
            <div class="title">Материалы и выполненные работы:</div>
            <div class="info">
                <pre>{{ $repair->works }}</pre>
            </div>
        </div>
    @endif

    @if(Storage::disk('ut_1c8')->exists('common/Акт выполненных работ № '.$repair->id_1c.'.pdf'))
        <div class="info-line">
            <div class="title">Акт выполненных работ:</div>
            <div class="info">
                <a 
                    style="color: blue;"
                    class="underline text-red-200" 
                    href="{{Storage::disk('ut_1c8')->url('common/Акт выполненных работ № '.$repair->id_1c.'.pdf')}}" 
                    target="_blank">Открыть</a>
            </div>
        </div>
    @endif
    @if(Storage::disk('ut_1c8')->exists('common/Заключение диагностики № '.$repair->id_1c.'.pdf'))
        <div class="info-line">
            <div class="title">Заключение диагностики:</div>
            <div class="info">
                <a 
                    style="color: blue;" 
                    class="underline text-red-200" 
                    href="{{Storage::disk('ut_1c8')->url('common/Заключение диагностики № '.$repair->id_1c.'.pdf')}}"
                    target="_blank">Открыть</a>
            </div>
        </div>  
    @endif
</div>
