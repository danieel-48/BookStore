<?php

namespace App\Http\Requests\Sales;

use Illuminate\Foundation\Http\FormRequest;

class SalesListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['nullable', 'exists:clients,id'],
            'book_id' => ['nullable', 'exists:books,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'date' => ['nullable', 'date'],
        ];
    }
}
