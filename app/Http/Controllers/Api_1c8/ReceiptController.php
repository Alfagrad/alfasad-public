<?php

namespace App\Http\Controllers\Api_1c8;

use App\Http\Controllers\Api_1c8\Traits\CanValidate;
use App\Http\Requests\ReceiptRequest;
use App\Models\Item;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    use CanValidate;

    public function createOrUpdate(Request $request): Response
    {
        /** Оборачиваем, если товар один */
        $request->xml['items']['item'] = array_wrap_if_single($request->xml['items']['item']);

        /** Валидация */
        $validated = $this->validate($request->xml, ReceiptRequest::class);
        if (!is_array($validated)) {
            return $validated;
        }


        /** Оставдяем только существующие товары 
         * (По согласованию с Виктором Масленченко https://alfastok.bitrix24.by/workgroups/group/132/tasks/task/view/176356/?any=group%2F132%2Ftasks%2Ftask%2Fview%2F176356%2F&MID=1484916#com1484916) 
         */
        $items = $request->xml['items']['item'];
        $existedItems = Item::select('uuid')->whereIn('uuid', array_column($items, 'item_uuid'))->get()->pluck('uuid')->all();
        $items = array_filter($items, fn(array $item): bool => in_array($item['item_uuid'], $existedItems));

        DB::beginTransaction();
        $receipt = Receipt::updateOrCreate(['uuid' => $validated['uuid']], $validated);
        $receipt->items()->sync($items ?? []);
        DB::commit();

        return response('Поступление добавлено');
    }
}
