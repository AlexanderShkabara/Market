<?php

namespace App\Http\Requests\Admins\User;

use App\Models\User;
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
            'name' => 'required|string',
            'email' => 'required|string|unique:users,email,' . auth()->user()->id,
            'password' => 'required|string|confirmed',
            'role_id' => 'required|integer|exists:roles,id'
        ];
    }
}
