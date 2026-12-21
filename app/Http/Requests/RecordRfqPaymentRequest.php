<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordRfqPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view rfqs') ?? false;
    }

    public function rules(): array
    {
        return [
            'quotation_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'string', 'max:100'],
            'transaction_reference' => ['nullable', 'string', 'max:150'],
            'paid_at' => ['required', 'date', 'after_or_equal:today'],
            'screenshot' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }
}
