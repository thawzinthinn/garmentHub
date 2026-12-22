<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalesRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view sales') ?? false;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:180'],
            'stock_key' => ['required', 'string', 'max:200'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'total_amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', Rule::in(['cash', 'bank-transfer', 'mobile-wallet'])],
            'status' => ['required', Rule::in(['pending', 'completed', 'cancelled'])],
        ];
    }
}
