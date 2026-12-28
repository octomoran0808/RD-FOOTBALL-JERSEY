<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'product_size_id' => ['required', 'exists:product_sizes,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'custom_name' => ['nullable', 'string', 'max:15', 'regex:/^[A-Za-z0-9\s\.\-]*$/'],
            'custom_number' => ['nullable', 'string', 'max:2', 'regex:/^[0-9]{1,2}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_size_id.required' => 'Silakan pilih ukuran jersey terlebih dahulu.',
            'quantity.min' => 'Jumlah minimal pembelian adalah 1 pcs.',
            'custom_number.regex' => 'Nomor punggung harus berupa 1 atau 2 digit angka.',
        ];
    }
}
