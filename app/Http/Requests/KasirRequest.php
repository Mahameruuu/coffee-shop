<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KasirRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, \Illuminate\Contracts\Validation\ValidationRule|string>|string>
     */
    public function rules(): array
    {
        return [
            'nama_kasir' => ['required', 'string', 'max:100'],
            'id_cabang' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
