<?php

namespace App\Repositories\Interfaces;

use Illuminate\Http\Response;

interface NomenclatureTypeRepositoryInterface
{
    public function postCreateOrUpdate($data): Response;
}