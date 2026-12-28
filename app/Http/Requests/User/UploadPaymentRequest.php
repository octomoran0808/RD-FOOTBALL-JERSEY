<?php

namespace App\Http\Requests\User;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', 'string', Rule::in(array_keys(Payment::METHODS))],
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_account' => ['required', 'string', 'max:60'],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }

    public function messages(): array
    {
        return [
            'proof_image.required' => 'Bukti transfer wajib diunggah.',
            'proof_image.image' => 'File bukti transfer harus berupa gambar.',
            'proof_image.max' => 'Ukuran file maksimal 3 MB.',
        ];
    }
}
