<?php

namespace App\Repositories\Interfaces;

use App\Models\Debt;
use App\Models\ProfileRealization;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProfileOrdersRepositoryInterface
{
    public function getProfileOrders(int $profile_id, int $ordersCount): LengthAwarePaginator;
    public function getProfileReturns(int $profile_id, int $returnsCount): LengthAwarePaginator;
    public function getProfileDebts(int $profile_id, bool $onlyExpired = false): Debt;
    public function getProfileRealization(int $profile_id): ProfileRealization|null;
    public function getProfileManagerContact(int $profile_id): array;
    public function getProfileRepairs(int $profile_id): Collection;
}