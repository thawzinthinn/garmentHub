<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordMaterialUsageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('record material usage') ?? false;
    }

    public function rules(): array
    {
        return [
            'material_index' => ['required', 'integer', 'min:0'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'used_on' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
