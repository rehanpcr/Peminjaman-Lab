<?php

namespace App\Http\Requests;

use App\Rules\AccountPassword;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manageProfile', $this->user()) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:120',
            'current_password' => 'required_with:password|nullable|string|max:128|current_password',
            'password' => ['sometimes', ...AccountPassword::rules()],
            'role' => 'prohibited', 'active' => 'prohibited', 'email' => 'prohibited',
        ];
    }
}
