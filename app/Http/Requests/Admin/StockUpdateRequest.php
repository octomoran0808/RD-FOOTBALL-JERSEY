<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StockUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stocks' => ['required', 'array'],
            'stocks.S' => ['required', 'integer', 'min:0'],
            'stocks.M' => ['required', 'integer', 'min:0'],
            'stocks.L' => ['required', 'integer', 'min:0'],
            'stocks.XL' => ['required', 'integer', 'min:0'],
            'stocks.XXL' => ['required', 'integer', 'min:0'],
        ];
    }
}
