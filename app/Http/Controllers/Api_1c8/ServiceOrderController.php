<?php

namespace App\Http\Controllers\Api_1c8;

use Illuminate\Http\Request;

class ServiceOrderController extends BaseController
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function actCreateOrUpdate(Request $request): void {}

    public function conclusionCreateOrUpdate(Request $request): void {}
}
