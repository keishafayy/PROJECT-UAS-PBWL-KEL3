<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateIngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $ingredientId = $this->route('ingredient')?->id;

        return [
            'nama' => ['required', 'string', 'max:255', Rule::unique('ingredients', 'nama')->ignore($ingredientId)],
            'satuan' => ['required', 'string', 'max:50'],
        ];
    }
}
