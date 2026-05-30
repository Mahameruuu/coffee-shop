<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransaksiRequest extends FormRequest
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
            'id_kasir' => ['required', 'exists:kasir,id_kasir'],
            'id_member' => ['nullable', 'exists:member,id_member'],
            'voucher' => ['nullable', 'numeric', 'min:0'],
            'uang_tunai' => ['required', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'exists:menu,id_menu'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.diskon' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
