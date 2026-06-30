<?php

namespace App\Http\Controllers\Api_1c8;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function __construct()
    {}

    public function postCreateOrUpdate(Request $request) 
    {
        try {           
            $xml = $request->xml;

            if(!empty($xml['counterparty'])){
                $customersData = $xml['counterparty'];

                if (isset($customersData['uuid'])) {
                    $customersData = [$customersData];
                }
            } else {
                if (isset($xml['uuid'])) {
                    $customersData = [
                        [
                            'uuid' => $xml['uuid'] ?? null,
                            'type' => $this->normalizeValue($xml['type'] ?? null),
                            'unp' => $this->normalizeValue($xml['unp'] ?? null),
                            'legal_name' => $this->normalizeValue($xml['legal_name'] ?? null),
                            'working_name' => $this->normalizeValue($xml['working_name'] ?? null),
                            'address' => $this->normalizeValue($xml['address'] ?? null),
                            'partner' => $this->normalizeValue($xml['partner'] ?? null),
                            'manager' => $this->normalizeValue($xml['manager'] ?? null),
                        ]
                    ];
                } else {
                    // Нет данных
                    return response("Нет данных для обработки", 400);
                }
            }

            $upsertCustomers = [];
            foreach ($customersData as $customer) {
                $upsertCustomers[] = [
                    'uuid' => $customer['uuid'] ?? null,
                    'type' => $this->normalizeValue($customer['type'] ?? null),
                    'unp' => $this->normalizeValue($customer['unp'] ?? null),
                    'legal_name' => $this->normalizeValue($customer['legal_name'] ?? null),
                    'working_name' => $this->normalizeValue($customer['working_name'] ?? null),
                    'address' => $this->normalizeValue($customer['address'] ?? null),
                    'partner' => $this->normalizeValue($customer['partner'] ?? null),
                    'manager' => $this->normalizeValue($customer['manager'] ?? null),
                ];
            }

            Customer::upsert(
                $upsertCustomers,
                ['uuid'],
                [
                    'type',
                    'unp',
                    'legal_name',
                    'working_name',
                    'address',
                    'partner',
                    'manager',
                ]
            );
    
            return response("Информация о клиентах установлена успешно.");
        } catch (\Throwable $th) {
            Log::error('Error in postCreateOrUpdate customers: ' . $th->getMessage());
            return response("Произошла ошибка: " . $th->getMessage(), 500);
        }
    }

    private function normalizeValue($value)
    {
        if (is_array($value) && empty($value)) {
            return '';
        }
        return $value ?? '';
    }
}
