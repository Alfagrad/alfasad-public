<?php

namespace App\Http\Controllers\Api_1c8;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\SaleRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SaleSyncController extends Controller
{
    public function __construct(
        private readonly SaleRepositoryInterface $saleRepository
        )
    {
    }

    public function postCreateOrUpdate(Request $request): Response
    {
        $xml = $request->xml;

        return $this->saleRepository->postCreateOrUpdate($xml);
    }
}
