<?php

namespace App\Http\Controllers\Api_1c8;

use App\Models\Profile;
use App\Models\ProfileRealization;
use App\Repositories\Interfaces\ProfileOrdersRepositoryInterface;
use App\Helpers\DataFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\JsonResponse;

class ProfileController extends BaseController
{
    public function __construct(
        Request $request,
        private readonly ProfileOrdersRepositoryInterface $profileOrdersRepository,
        private readonly DataFormatter $dataFormatter,
    ) {
        parent::__construct($request);
    }

    public function postCreateOrUpdateSale(Request $request, Profile $profileModel)
    {
        try {
            $xml = collect($request->xml['partners']['partner'])
                ->filter(fn(array $profile): bool => !empty($profile['unp']))
                ->all();

            $unpsFromXml = array_map('intval', array_column($xml, 'unp'));

            $existingProfiles = $profileModel
                ->whereIn('unp', $unpsFromXml)
                ->whereNotNull('unp')
                ->pluck('unp')
                ->toArray();

            $filteredXml = array_filter($xml, fn($item) => in_array(intval($item['unp']), $existingProfiles));

            DB::transaction(function () use ($filteredXml) {
                foreach ($filteredXml as $data) {
                    $unp = intval($data['unp']);
                    $realizationSum = isset($data['sale']) ? floatval($data['sale']) : 0;

                    ProfileRealization::updateOrCreate(
                        ['unp' => $unp],
                        ['realization_sum' => $realizationSum]
                    );
                }
            });

            return response("Реализация клиентов установлена успешно.");
        } catch (\Throwable $th) {
            Log::error('Error in postCreateOrUpdateSale: ' . $th->getMessage());
            return response("Произошла ошибка: " . $th->getMessage(), 500);
        }
    }

    public function profileOrders(int $profile_id, int $ordersCount = 1): JsonResponse
    {
        if (Profile::find($profile_id) !== null) {
            $orders = $this->profileOrdersRepository
                ->getProfileOrders($profile_id, $ordersCount);

            $formattedOrders = $this->dataFormatter
                ->formatOrdersData($orders);

            return response()->json($formattedOrders);
        }

        return response()->json(['message' => 'Profile was not found'], 404);
    }

    public function getProfileReturns(int|null $profile_id = null, int|null $returnsCount = 1): JsonResponse
    {
        if (Profile::find($profile_id) !== null) {
            $returns = $this->profileOrdersRepository
                ->getProfileReturns($profile_id, $returnsCount);

            $formattedReturns = $this->dataFormatter
                ->formatedReturnsData($returns);

            return response()->json($formattedReturns, 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'message' => 'Profile was not found',
            'code' => 404
        ]);
    }

    public function getProfileDebts(int|null $profile_id = null): JsonResponse
    {
        if (Profile::find($profile_id) !== null) {
            $debtsAll = $this->profileOrdersRepository
                ->getProfileDebts($profile_id, false)->toArray();

            $debtsToPay = $this->profileOrdersRepository
                ->getProfileDebts($profile_id, true)->toArray();

            $debtsData = [
                'all_realization_sum' => round($debtsAll['total_sum'], 2),
                'debts_to_pay' => round($debtsToPay['total_sum'], 2),
            ];

            return response()->json($debtsData, 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'message' => 'Profile was not found',
            'code' => 404
        ]);
    }

    public function getProfileRealization(int|null $profile_id = null): JsonResponse
    {
        if (Profile::find($profile_id) !== null) {
            $realization = $this->profileOrdersRepository
                ->getProfileRealization($profile_id);

            return response()->json($this->dataFormatter->formatedProfileRealizationData($realization), 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'message' => 'Profile was not found',
            'code' => 404
        ]);
    }

    public function getProfileManagerContact(int|null $profile_id = null): JsonResponse
    {
        if (Profile::find($profile_id) !== null) {
            $managerContact = $this->profileOrdersRepository
                ->getProfileManagerContact($profile_id);

            return response()->json($managerContact, 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'message' => 'Profile was not found',
            'code' => 404
        ]);
    }

    public function getProfileRepairs(int|null $profile_id = null): JsonResponse
    {
        if (Profile::find($profile_id) !== null) {
            $repairs = $this->profileOrdersRepository
                ->getProfileRepairs($profile_id);

            $formatedRepairs = $this->dataFormatter
                ->formatedProfileRepairsData($repairs);

            return response()->json($formatedRepairs, 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'message' => 'Profile was not found',
            'code' => 404
        ]);
    }
}