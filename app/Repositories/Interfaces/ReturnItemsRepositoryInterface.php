<?php

namespace App\Repositories\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ReturnItemsRepositoryInterface
{
    public function returnedItemsQuery(): LengthAwarePaginator;
    public function getManagerReturnItemsToConfirm(string $staff_uuid): LengthAwarePaginator;
    public function createReturnSale($uuidPartner, array $productsData, string $unp, $comment, string $status);

    public function getReturnClientItemsToConfirm(string $unp): array;
}