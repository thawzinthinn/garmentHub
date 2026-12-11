<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewSupplierPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view material requests') ?? false;
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:paid,failed'],
            'response' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
