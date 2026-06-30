<?php

namespace App\Http\Controllers\Api_1c8\Traits;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

trait CanValidate
{
    public function validate(array $data, array|string $rules): array|Response
    {
        $rules = is_string($rules) ? app($rules)->rules() : $rules;
        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            return response(implode(',', $validator->errors()->all()), 403);
        }
        return $validator->validated();
    }
}
