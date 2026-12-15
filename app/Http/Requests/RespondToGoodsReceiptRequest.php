<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RespondToGoodsReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view shipments and delivery') ?? false;
    }

    public function rules(): array
    {
        return [
            'delivery_response' => ['required', 'in:confirm_remaining_delivery,partial_delivery,unable_to_deliver_now'],
            'expected_remaining_delivery_date' => [
                'required_if:delivery_response,confirm_remaining_delivery,partial_delivery',
                'nullable', 'date', 'after_or_equal:today',
            ],
            'delivery_response_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
