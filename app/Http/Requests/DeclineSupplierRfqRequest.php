<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeclineSupplierRfqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view material requests') ?? false;
    }

    public function rules(): array
    {
        return ['reason' => ['required', 'string', 'max:2000']];
    }
}
