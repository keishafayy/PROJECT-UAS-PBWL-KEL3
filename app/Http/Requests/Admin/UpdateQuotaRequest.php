<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQuotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $quota = $this->route('quota');

        return [
            'tanggal' => ['required', 'date', Rule::unique('daily_quotas', 'tanggal')->ignore($quota?->id)],
            'kuota' => ['required', 'integer', 'min:' . ($quota?->terpakai ?? 0)],
        ];
    }
}
