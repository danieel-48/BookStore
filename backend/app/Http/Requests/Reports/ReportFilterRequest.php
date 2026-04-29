<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;

class ReportFilterRequest extends FormRequest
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
