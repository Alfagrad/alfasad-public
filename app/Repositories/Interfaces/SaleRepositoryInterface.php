<?php

namespace App\Repositories\Interfaces;

use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use App\Models\Profile;

interface SaleRepositoryInterface
{
    public function postCreateOrUpdate($data): Response;

    public function isValidDate($date): bool;

    public function getProfileSaleProducts(Profile $profile): Collection;
    public function getCustomerSaleProductsByManager(string $partnersUuid): Collection;
}