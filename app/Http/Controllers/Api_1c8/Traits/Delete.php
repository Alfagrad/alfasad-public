<?php

namespace App\Http\Controllers\Api_1c8\Traits;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

trait Delete
{

    public function delete(Request $request): Response
    {
        if (!($this->model ?? false)) {
            return abort(500, 'Нет модели');
        }

        app($this->model)->whereUuid($request->xml['uuid'])->hide();

        return response('Характеристика помечена на удаление');
    }
}
