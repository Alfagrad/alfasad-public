<?php

namespace App\Http\Controllers\Api_1c8;

use App\Helpers\XMLHelper;
use App\Models\Adaptors\Values\ArrayToString;
use App\Models\Employees;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class EmployeeController extends BaseController
{

    public function createEmployees(Request $request, Staff $employee): Response
    {
        $xml = $request->xml;

        $arrayToString = new ArrayToString();

        $xml = array_map(fn(array|string $field): ?string => $arrayToString($field, ''), $xml);

        $employeeData = [
            'uuid' => $xml['uuid'],
            'assistant_uuid' => isset($xml['assistant']) && $this->checkIfAssistantExists($xml['assistant']) ? $xml['assistant'] : null,
            'invalid' => $xml['invalid'] ?? 0,
            'email' => $xml['email'],
            'name' => $xml['name'],
            'fio' => $xml['fio'],
            'gender' => $xml['gender'],
            'position' => $xml['position'],
            'saler' => $xml['saler'],
            'phone' => $xml['phone'],
            'viber' => $xml['viber'],
            'telegram' => $xml['telegram'],
            'skype' => is_array($xml['skype']) ? implode(', ', $xml['skype']) : ($xml['skype'] ?? null),
            'bitrix' => empty($xml['bitrix']) ? null : $xml['bitrix'],
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $employee->updateOrCreate(
            ['uuid' => $employeeData['uuid']],
            $employeeData
        );

        return response('Сотрудник добавлен');
    }



    public function syncEmployees(XMLHelper $XMLHelper, Request $request, Staff $employee): \Illuminate\Foundation\Application|Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        $xml = $XMLHelper->get_xml($request, true);

        $incomingUuids = collect($xml['employee'])->pluck('uuid')->filter()->unique()->toArray();

        $employee->whereNotIn('uuid', $incomingUuids)->update(['invalid' => 1]);

        $employeeUpsert = [];
        foreach ($xml['employee'] as $empl) {
            $employeeUpsert[] = [
                'uuid' => $empl['uuid'],
                'assistant_uuid' => isset($empl['assistant']) && $this->checkIfAssistantExists($empl['assistant']) ? $empl['assistant'] : null,
                'invalid' => $empl['invalid'] ?? 0,
                'email' => $empl['email'],
                'name' => $empl['name'],
                'fio' => $empl['fio'],
                'gender' => $empl['gender'],
                'position' => $empl['position'],
                'saler' => $empl['saler'],
                'phone' => $empl['phone'],
                'telegram' => $xml['telegram'],
                'viber' => $empl['viber'],
                'skype' => is_array($empl['skype']) ? implode(', ', $empl['skype']) : ($empl['skype'] ?? null),
                'bitrix' => empty($empl['bitrix']) ? null : $empl['bitrix'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $chunks = array_chunk($employeeUpsert, 1000);

        foreach ($chunks as $chunk) {
            $employee->upsert($chunk, ['uuid']);
        }

        return response('Сотрудники синхронизированы');
    }


    public function postDelete(Request $request, Staff $employee)
    {
        $uuid = $request->xml['uuid'] ?? null;

        if (!$uuid) {
            return response('UUID не передан', 400);
        }

        $updated = $employee->where('uuid', $uuid)->update(['invalid' => 1]);

        if (!$updated) {
            return response("Сотрудник с UUID {$uuid} не найден", 404);
        }

        return response("Сотрудник {$uuid} помечен как удалённый!");
    }

    private function checkIfAssistantExists($assistantUuid)
    {
        return Staff::where('uuid', $assistantUuid)->exists();
    }
}
