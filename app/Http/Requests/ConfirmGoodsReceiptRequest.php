<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmGoodsReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view goods receiving') ?? false;
    }

    public function rules(): array
    {
        return [
            'received_quantity' => ['required', 'array', 'min:1'],
            'received_quantity.*' => ['required', 'numeric', 'min:0'],
            'rejected_quantity' => ['required', 'array'],
            'rejected_quantity.*' => ['required', 'numeric', 'min:0'],
            'rejection_reason' => ['nullable', 'array'],
            'rejection_reason.*' => ['nullable', 'string', 'max:500'],
            'receipt_note' => ['nullable', 'string', 'max:2000'],
            'request_supplier_update' => ['nullable', 'boolean'],
            'supplier_response_request_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
