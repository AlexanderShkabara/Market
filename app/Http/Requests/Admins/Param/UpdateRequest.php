<?php

namespace App\Http\Requests\Admins\Param;

use App\Enums\ParamTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'is_show_in_card' => 'nullable|boolean',
            'filter_type' => 'required|integer|in:' . ParamTypeEnum::valuesAsString(),
        ];
    }
}
