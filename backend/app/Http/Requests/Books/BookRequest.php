<?php

namespace App\Http\Requests\Books;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:250', 'regex:/^[\pL\d\s\'.:,()\-]+$/u'],
            'author' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\'.-]+$/u'],
            'category' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\'.-]+$/u'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['required', 'integer', 'min:1'],
        ];
    }
}
