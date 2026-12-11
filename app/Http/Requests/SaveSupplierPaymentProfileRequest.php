<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSupplierPaymentProfileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['methods', 'details'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => json_decode($this->input($field), true)]);
            }
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->can('view material requests') ?? false;
    }

    public function rules(): array
    {
        return [
            'methods' => ['required', 'array', 'min:1'],
            'methods.*' => ['required', 'string', Rule::in(['KBZPay', 'WavePay', 'Bank Transfer', 'Other Mobile Wallet'])],
            'details' => ['required', 'array'],
            'qr_files' => ['nullable', 'array'],
            'qr_files.*' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }
}
