<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'period' => ['required', Rule::in(['daily', 'monthly', 'yearly'])],
            'client_id' => ['nullable', 'exists:clients,id'],
            'book_id' => ['nullable', 'exists:books,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'date' => ['nullable', 'date'],
        ];
    }
}
