<?php

namespace App\Http\Requests\Clients;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('client');

        return [
            'name' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\'.-]+$/u'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:50', 'unique:clients,email,'.($id ?: 'NULL').',id'],
            'phone' => ['nullable', 'required_without:email', 'digits:10'],
        ];
    }
}
