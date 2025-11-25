<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/',
            'grade_year' => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Phone number must be in valid international format',
        ];
    }
}