<?php

namespace App\Repositories;

use App\Models\NomenclatureType;
use App\Repositories\Interfaces\NomenclatureTypeRepositoryInterface;
// use DateTime;
// use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
// use Illuminate\Database\Eloquent\Collection;

class NomenclatureTypeRepository implements NomenclatureTypeRepositoryInterface
{
    public function postCreateOrUpdate($xml): Response
    {
        try {

            $rows = [];

            if (isset($xml['product_type'])) {

                foreach ($xml['product_type'] as $item) {
                    $rows[] = [
                        'uuid' => (string) $item['uuid'],
                        'name' => (string) $item['name'],
                        'parent_uuid' => !empty($item['parent_uuid']) ? (string) $item['parent_uuid'] : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

            } else {
                $rows[] = [
                    'uuid' => (string) $xml['uuid'],
                    'name' => (string) $xml['name'],
                    'parent_uuid' => !empty($xml['parent_uuid']) ? (string) $xml['parent_uuid'] : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            NomenclatureType::upsert(
                $rows,
                ['uuid'],
                ['name', 'parent_uuid', 'updated_at']
            );

            Log::info('Типы номенклатуры успешно синхронизированы', [
                'count' => count($rows)
            ]);

            return response('Типы номенклатуры синхронизированы');

        } catch (\Throwable $e) {

            Log::error('Ошибка синхронизации типов номенклатуры', [
                'message' => $e->getMessage(),
                'xml' => $xml
            ]);

            return response($e->getMessage(), 500);
        }
    }
}
