<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveSupplierPaymentProfileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
    }

    public function authorize(): bool
    {
        return $this->user()?->can('view material requests') ?? false;
    }

    public function rules(): array
    {
        return [
            'payment_name' => ['required', 'string', 'max:100'],
            'account_holder_name' => ['required', 'string', 'max:150'],
            'account_number' => ['required', 'string', 'max:100'],
            'payment_image' => [$this->route('profile') ? 'nullable' : 'required', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }
}
