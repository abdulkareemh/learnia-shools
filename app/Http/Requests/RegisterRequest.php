<?php

namespace App\Http\Requests;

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
            'phone' => 'required|string|regex:/^\+971[0-9]{9}$/|unique:users,phone',
            'device_fingerprint' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Phone number must be in UAE format: +971XXXXXXXXX',
            'phone.unique' => 'This phone number is already registered',
            'name.required' => 'Name is required',
        ];
    }

    /**
     * Get validated data with defaults
     */
    public function getValidatedData(): array
    {
        return [
            'name' => $this->validated()['name'],
            'phone' => $this->validated()['phone'],
            'device_fingerprint' => $this->validated()['device_fingerprint'] ?? null,
        ];
    }
}