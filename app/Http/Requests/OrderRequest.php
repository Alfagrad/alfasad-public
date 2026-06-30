<?php

namespace App\Http\Requests;

use App\Rules\NotHidden;
use Illuminate\Foundation\Http\FormRequest;
// use Illuminate\Contracts\Validation\Validator;
use App\Enums\Agreements;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = profile()->role->isClient() || profile()->agreement->uuid == Agreements::ClientService->value
            ? [
                'delivery_id' => 'required|integer|exists:deliveries,id',
                'address' => 'nullable|string',
                'agreement_uuid' => ['required', 'uuid', 'exists:agreements,uuid', new NotHidden('agreements', 'uuid')],
                'comment' => 'nullable|string',
                'address_text' => 'required|string',
                'partner_text' => 'required|string'
            ]
            : [
                'client_name' => ['required', 'string'],
                'client_phone' => ['required', 'string'],
                'delivery_id' => 'required|integer|exists:deliveries,id',
                'item_name' => ['required', 'string'],
                'item_uuid' => ['required', 'uuid'],
                'item_sn' => ['required', 'string'],
                'item_sale_date' => ['required', 'date'],
                'item_defect' => ['required', 'string'],
                'item_diagnostic' => ['required', 'string'],
                'comment' => 'nullable|string',
                'photos' => 'nullable|array|max:5',
                'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10000'
            ];

        return array_merge(
            app(CartSelectRequest::class)->rules(),
            $rules
        );
    }

    // protected function failedValidation(Validator $validator)
    // {
    //     dd($validator->failed());
    // }
}
