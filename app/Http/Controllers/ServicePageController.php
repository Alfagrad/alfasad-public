<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Repair;
use App\Traits\RepairServiceTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicePageController extends Controller
{
    use RepairServiceTrait;

    public function index()
    {
        $service = Page::find(23);

        return view('open_service_address', compact('service'));
    }

    public function serviceDocs()
    {
        $service = Page::find(24);

        return view('open_service_docs', compact('service'));
    }

    public function eripPay()
    {
        $service = Page::find(25);

        return view('open_service_erip', compact('service'));
    }

    public function repairStatus(Request $request)
    {
        if (\Route::currentRouteName() == 'openRepairStatus') {
            return view('open_service_repair_status');
        } else {
            $data = $this->getUserData($request);
            return view('close_service_repair_status')->with($data);
        }
    }

    public function ajaxGetRepair(Request $request): View|string
    {
        $this->validate($request, [
            'receipt_number' => 'string | max:10 | alpha_num | nullable',
            'serial_number' => 'string | max:30 | alpha_dash | nullable',
            'search' => 'string | max:7 | required',
        ]);

        // берем номер квитанции
        $receipt_number = $request->receipt_number;

        // берем серийный номер
        $serial_number = $request->serial_number;

        // берем тип поиска
        $search = $request->search;

        if ($search == 'receipt' && intval($receipt_number)) {
            $repair = Repair::where('id_1c', intval($receipt_number))
                ->first();

            if ($repair) {
                return view('general.ajax-repair-status', compact('repair'));
            } else {
                return "Ремонт по квитанции № {$request->receipt_number} не найден!";
            }
        }

        if ($search == 'serial' && $serial_number) {
            $repair = Repair::where('serial', 'like', '%' . $serial_number . '%')
                ->orderBy('id_1c', 'desc')
                ->first();

            if ($repair) {
                return view('general.ajax-repair-status', compact('repair'));
            } else {
                return "Ремонт по серийному № {$request->serial_number} не найден!";
            }
        }

        return "Некорректный запрос";
    }

    public function getServiceRepairStatus(Request $request): JsonResponse
    {
        
        $repair = Repair::where("id_1c", $request->service_id)->first();

        if (!$repair) {
            return response()->json([
                'message' => 'Ремонт не найден'
            ]);
        }

        $state = $this->getCurrentRepairServiceStatus($repair);

        return response()->json([
                'Квитанция' => $request->service_id . ' от ' . date('d.m.Y', strtotime($repair->receipt_date)),
                'Изделие:' => $repair->name,
                'Серийный номер:' => $repair->serial ? $repair->serial : 'Не указан',
                'Стоимость ремонта:' => $repair->repair_sum ? number_format($repair->repair_sum, 2, '.', '') . ' руб.' : 'Не указана',
                'Ремонт оплачен:' => $repair->paid,
                'Статус ремонта:' => $repair->state_id ? $repair->status : $state,
                'Комментарий:' => $repair->comment ? $repair->comment : 'Нет комментариев',
                'Материалы и выполненные работы:' => $repair->works ? $repair->works : 'Не указаны',
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}
