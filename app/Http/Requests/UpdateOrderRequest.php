<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('orders.update');
    }

    public function rules(): array
    {
        return [
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
            'order_type' => ['required', Rule::in([Order::TYPE_PICKUP, Order::TYPE_DELIVERY])],
            'status' => ['required', Rule::in([
                Order::STATUS_PENDING,
                Order::STATUS_IN_PREPARATION,
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ])],
            'delivery_address' => ['nullable', 'required_if:order_type,delivery', 'string', 'max:255'],
            'delivery_notes' => ['nullable', 'string'],
            'delivery_fee' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
