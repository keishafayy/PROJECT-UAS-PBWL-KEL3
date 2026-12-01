<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'is_valid' => ['required', 'boolean'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
