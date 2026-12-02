<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date', 'unique:daily_quotas,tanggal'],
            'kuota' => ['required', 'integer', 'min:1'],
        ];
    }
}
