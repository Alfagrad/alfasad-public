<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'keywords' => 'string|required|min:3',
            'search_type' => 'required|string|in:products,spares,cheaps',
            'page' => 'nullable|int|min:1',
        ];
    }
}
