<?php

namespace App\Http\Requests\Checkout;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'checkout_token' => ['required', 'string', 'max:100'],
            'address_id' => [
                'nullable',
                'integer',
                Rule::exists('addresses', 'id')->where(fn ($query) => $query->where('user_id', $this->user()->id)),
            ],
            'shipping_name' => ['required', 'string', 'max:120'],
            'shipping_email' => ['required', 'string', 'email', 'max:150'],
            'shipping_phone' => ['required', 'string', 'min:7', 'max:25'],
            'shipping_address_line_1' => ['required', 'string', 'max:255'],
            'shipping_address_line_2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_state' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'min:4', 'max:20'],
            'shipping_country' => ['required', 'string', 'max:80'],
            'payment_method' => ['required', 'string', Rule::in(['cod'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'save_address' => ['nullable', 'boolean'],
        ];
    }
}
