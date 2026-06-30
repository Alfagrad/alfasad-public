<?php

namespace App\Repositories;

use App\Models\Profile;
use App\Models\ProfileRealization;
use App\Models\Repair;
use App\Repositories\Interfaces\ProfileOrdersRepositoryInterface;
use App\Models\Debt;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProfileOrdersRepository implements ProfileOrdersRepositoryInterface
{
    public function getProfileOrders(int $profile_id, int $ordersCount): LengthAwarePaginator
    {
        return Profile::find($profile_id)
            ->orders()
            ->orderBy('id', 'desc')
            ->select('profile_id', 'id', 'id as order_number', 'price as total_price', 'calculation')
            ->with([
                'items' => function ($query) {
                    $query->select('items.id', 'items.id_1c')
                        ->withPivot('item_count', 'item_price');
                }
            ])
            ->paginate($ordersCount);
    }

    public function getProfileReturns(int $profile_id, int $returnsCount): LengthAwarePaginator
    {
        return Profile::find($profile_id)
            ->returnSales()
            ->with('returnSalesProducts.saleProduct.item', 'returnSalesProducts')
            ->orderBy('id', 'desc')
            ->select('id', 'comment', 'status', 'created_at')
            ->paginate($returnsCount);
    }

    public function getProfileDebts(int $profile_id, bool $onlyExpired = false): Debt
    {
        $query = Profile::find($profile_id)->debts();

        if ($onlyExpired) {
            $query->where('pay_date', '<', now()->format('Y-m-d'));
        }

        return $query->selectRaw('SUM(realization_sum) as total_realization_sum, SUM(sum) as total_sum')
            ->first();
    }

    public function getProfileRealization(int $profile_id): ProfileRealization|null
    {
        return Profile::find($profile_id)
            ->profileRealization()
            ->select('realization_sum')
            ->first();
    }

    public function getProfileManagerContact(int $profile_id): array
    {
        $profile = Profile::find($profile_id);

        $partner = $profile
            ->partner()
            ->first();

        if (!$partner) {
            return [
                'manager_tg_username' => null,
                'assistant_tg_username' => null
            ];
        }

        $staff = $partner
            ->staff()
            ->select('telegram', 'assistant_uuid')
            ->first();

        if (!$staff) {
            return [
                'manager_tg_username' => null,
                'assistant_tg_username' => null
            ];
        }

        return [
            'manager_tg_username' => $staff->telegram ?? null,
            'assistant_tg_username' => $staff->assistant->telegram ?? null
        ];
    }

    public function getProfileRepairs(int $profile_id): Collection
    {
        $partner = Profile::find($profile_id)->partner;

        if (!$partner) {
            return  new Collection();
        }

        $partnerUuids = $partner->partners()
            ->pluck('uuid')
            ->push($partner->uuid)
            ->push($partner->parent_uuid)
            ->toArray();
        
        return Repair::whereIn('partner_uuid', $partnerUuids)
            ->where('state', '!=', 7)
            ->orderBy('id', 'desc')
            ->get();
    }
}
