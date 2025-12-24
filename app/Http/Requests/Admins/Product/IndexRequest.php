<?php

namespace App\Http\Requests\Admins\Product;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => 'nullable|integer',
            'title' => 'nullable|string',
            'article' => 'nullable|string',
            'price_from' => 'nullable|integer',
            'price_to' => 'nullable|integer',
            'qty_from' => 'nullable|integer',
            'qty_to' => 'nullable|integer',
        ];
    }
}
