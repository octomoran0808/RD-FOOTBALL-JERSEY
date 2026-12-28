<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:menunggu_pembayaran,menunggu_verifikasi,diproses,dikemas,dikirim,selesai,dibatalkan'],
            'courier' => ['nullable', 'string', 'max:60'],
            'service_type' => ['nullable', 'string', 'max:60'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
        ];
    }
}
