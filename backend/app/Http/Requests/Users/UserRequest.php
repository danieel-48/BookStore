<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\'.-]+$/u'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($id)],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['ADMIN', 'EMPLOYEE'])],
        ];
    }
}
