<?php

namespace App\Http\Controllers\Api_1c8;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\NomenclatureTypeRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NomenclatureTypeController extends Controller
{
    public function __construct(
        private readonly NomenclatureTypeRepositoryInterface $saleRepository
        )
    {
    }

    public function postCreateOrUpdate(Request $request): Response
    {
        $xml = $request->xml;

        return $this->saleRepository->postCreateOrUpdate($xml);
    }
}
