<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConfirmOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('orders.confirm');
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', Rule::in(['cash', 'transfer', 'due', 'mixed'])],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'payments' => ['exclude_unless:payment_method,mixed', 'array'],
            'payments.*.method' => ['required', Rule::in(['cash', 'transfer'])],
            'payments.*.amount' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
