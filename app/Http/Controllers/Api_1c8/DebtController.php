<?php

namespace App\Http\Controllers\Api_1c8;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Helpers\XMLHelper;

use App\Models\Profile;
use App\Models\ProfileDebt;
use Illuminate\Support\Facades\DB;

class DebtController extends BaseController
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function postCreateOrUpdate(Request $request, Profile $profileModel)
    {

        $xml = collect(array_wrap_if_single($request->xml))->filter(fn(array $profile): bool => !empty($profile['unp']))->all();
        $xml = arr()->keyBy($xml, 'unp');

        $unps = array_keys($xml);

        $profiles = $profileModel->selectIn('unp', $unps)->unique('unp');

        $upsertDebts = [];
        foreach ($profiles as $profile) {
            $debts = $xml[$profile->unp]['debts']['debt'] ?? [];
            $debts = array_wrap_if_single($debts);

            $debts = array_map(fn(array $debt): array => array_merge(['unp' => $profile->unp], $debt), $debts);
            $upsertDebts[] = $debts;
        }

        $upsertDebts = arr()->collapse($upsertDebts);

        $profileDebtsModel = $profileModel->debts()->getRelated();

        DB::transaction(function () use ($profileDebtsModel, $unps, $upsertDebts) {
            $profileDebtsModel->whereIn('unp', $unps)->delete();
            $profileDebtsModel->upsert($upsertDebts, []);
        });


        return response("Долги установлены успешно.");
    }

    public function truncate(XMLHelper $XMLHelper, Request $request)
    {
        $xml = $request->xml;

        // если в запросе есть пустой тег delete
        if (isset($xml->delete) && empty(trim($xml->delete))) {

            // очищаем таблицу
            ProfileDebt::truncate();

            $response = response("Таблица очищена успешно.");
        } else {

            $response = response("Таблица НЕ очищена. Тег delete отсутствует или не пустой.");
        }

        return $response;
    }
}
