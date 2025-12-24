<?php

namespace App\Http\Requests\Clients\Profile;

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
            'user.name' => 'required|string',
            'user.email' => 'required|string',
            'surname' => 'required|string',
            'gender' => 'required|integer',
            'birthday_at' => 'nullable|date',
            'address' => 'required|string',
            'phone' => 'required|string',
        ];
    }
}
