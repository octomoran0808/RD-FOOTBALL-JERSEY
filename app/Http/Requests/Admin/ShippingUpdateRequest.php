<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ShippingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'courier' => ['required', 'string', 'max:60'],
            'service_type' => ['required', 'string', 'max:60'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:dikemas,dikirim,selesai'],
        ];
    }
}
