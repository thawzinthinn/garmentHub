<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSupplierQuotationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view material requests') ?? false;
    }

    public function rules(): array
    {
        return [
            'rfq_id' => ['required', 'integer', 'exists:rfqs,id'],
            'rfq_item_id' => ['required', 'integer', 'exists:rfq_items,id'],
            'rfq_recipient_id' => ['required', 'integer', 'exists:rfq_recipients,id'],
            'unit_price' => ['required', 'numeric', 'gt:0'],
            'offered_quantity' => ['required', 'numeric', 'gt:0'],
            'measurement_unit_id' => ['required', 'integer', 'exists:measurement_units,id'],
            'delivery_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'valid_until' => ['required', 'date', 'after_or_equal:today'],
            'payment_terms' => ['required', Rule::in(['Full Advance', 'Partial Advance', 'Payment on Delivery', 'Credit', 'Custom'])],
            'advance_percentage' => ['nullable', 'integer', 'between:1,100'],
            'payment_note' => ['nullable', 'string', 'max:2000'],
            'payment_methods' => ['required', 'array', 'min:1'],
            'payment_methods.*' => ['required', 'string', Rule::in(['KBZPay', 'WavePay', 'Bank Transfer', 'Other Mobile Wallet'])],
            'payment_details' => ['nullable', 'array'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
