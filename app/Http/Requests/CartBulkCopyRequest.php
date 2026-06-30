<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartBulkCopyRequest extends CartBulkRequest
{

    public function rules(): array
    {

        return array_merge(parent::rules(), app(CartSelectRequest::class)->rules());
    }
}
