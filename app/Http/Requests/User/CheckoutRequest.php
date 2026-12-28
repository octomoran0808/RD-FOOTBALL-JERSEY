<?php

namespace App\Http\Requests\User;

use App\Models\Payment;
use App\Models\Shipping;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $hasAddressId = $this->filled('address_id');

        return [
            'address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'recipient_name' => [Rule::requiredIf(! $hasAddressId), 'nullable', 'string', 'max:120'],
            'recipient_phone' => [Rule::requiredIf(! $hasAddressId), 'nullable', 'string', 'max:30'],
            'shipping_address' => [Rule::requiredIf(! $hasAddressId), 'nullable', 'string', 'max:500'],
            'shipping_city' => [Rule::requiredIf(! $hasAddressId), 'nullable', 'string', 'max:100'],
            'shipping_province' => [Rule::requiredIf(! $hasAddressId), 'nullable', 'string', 'max:100'],
            'shipping_postal_code' => [Rule::requiredIf(! $hasAddressId), 'nullable', 'string', 'max:20'],
            'save_address' => ['nullable', 'boolean'],
            'address_label' => ['nullable', 'string', 'max:50'],
            'shipping_method' => ['required', 'string', Rule::in(array_keys(Shipping::COURIERS))],
            'payment_method' => ['required', 'string', Rule::in(array_keys(Payment::METHODS))],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
