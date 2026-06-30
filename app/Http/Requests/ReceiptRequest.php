<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class ReceiptRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid'],
            'items.item' => ['required', 'array'],
            'items.item.*.item_uuid' => ['required', 'uuid'],
            'items.item.*.count' => ['required', 'integer', 'min:0'],
            'receipt_date' => ['required', 'date'],
        ];
    }

    protected function failedValidation(Validator $validator) {}
}
