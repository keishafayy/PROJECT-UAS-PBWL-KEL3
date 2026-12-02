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
            'catatan_penolakan' => ['required_if:is_valid,false', 'nullable', 'string', 'max:1000'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_penolakan.required_if' => 'Alasan penolakan wajib diisi saat menolak bukti pembayaran.',
        ];
    }
}
