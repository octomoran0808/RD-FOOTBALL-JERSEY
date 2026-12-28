<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'club_id' => ['required', 'exists:clubs,id'],
            'name' => ['required', 'string', 'max:180'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($productId)],
            'season' => ['required', 'string', 'max:30'],
            'jersey_type' => ['required', 'in:home,away,third,retro,custom'],
            'version' => ['required', 'in:fan_version,player_version'],
            'allow_custom_name' => ['nullable', 'boolean'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:1000'],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'status' => ['required', 'in:active,inactive,archived'],
            'is_featured' => ['nullable', 'boolean'],
            'stocks' => ['required', 'array'],
            'stocks.S' => ['required', 'integer', 'min:0'],
            'stocks.M' => ['required', 'integer', 'min:0'],
            'stocks.L' => ['required', 'integer', 'min:0'],
            'stocks.XL' => ['required', 'integer', 'min:0'],
            'stocks.XXL' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'discount_price.lt' => 'Harga diskon harus lebih kecil daripada harga normal.',
            'sku.unique' => 'Kode SKU sudah digunakan produk lain.',
        ];
    }
}
