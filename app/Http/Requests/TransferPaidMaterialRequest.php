<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferPaidMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view shipments and delivery') ?? false;
    }

    public function rules(): array
    {
        return [
            'transfer_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
