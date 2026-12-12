<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewSupplierPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) ($this->user()?->can('view purchase orders')
            || $this->user()?->can('view material requests'));
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:paid,failed'],
            'response' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
