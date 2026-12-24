<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMonitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'url' => ['required', 'url', 'max:255'],
            'method' => ['required', 'in:GET,POST'],
            'expected_status' => ['required', 'integer', 'between:100,599'],
            'interval_minutes' => ['required', 'integer', 'in:1,5,10,15,30,60'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'url.url' => 'Please enter a valid URL, starting with http:// or https://',
            'expected_status.between' => 'Status code must be between 100 and 599.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // unchecked checkbox sends nothing, so force 0/1
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
