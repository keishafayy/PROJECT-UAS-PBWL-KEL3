<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pelanggan';
    }

    public function rules(): array
    {
        return [
            'tanggal_kirim' => ['required', 'date', 'after:today'],
            'alamat_pengiriman' => ['required', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_kirim.required' => 'Silakan pilih tanggal pengantaran.',
            'tanggal_kirim.after' => 'Tanggal pengantaran minimal H+1 (besok atau setelahnya).',
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
            'items.required' => 'Pilih minimal satu menu sebelum checkout.',
            'items.min' => 'Pilih minimal satu menu sebelum checkout.',
        ];
    }
}
