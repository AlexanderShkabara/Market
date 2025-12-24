<?php

namespace App\Http\Requests\Admins\Role;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string'
        ];
    }

    protected function passedValidation()
    {
        $this->merge([
            'user_id' => auth()->user()->id,
        ]);
    }
}
