<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('id') ?? $this->user()->id;

        return [
            'name'                  => 'sometimes|string|max:255',
            'email'                 => ['sometimes', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password'              => 'sometimes|min:8|confirmed',
            'password_confirmation' => 'required_with:password',
            'avatar'                => 'sometimes|image|max:2048',
        ];
    }
}