<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WageLedgerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view employee wages') ?? false;
    }

    public function rules(): array
    {
        $creating = $this->isMethod('POST');

        return [
            'employee_id' => [$creating ? 'required' : 'sometimes', 'integer', 'exists:users,id'],
            'work_date' => [$creating ? 'required' : 'sometimes', 'date', 'before_or_equal:today'],
            'amount' => [$creating ? 'required' : 'sometimes', 'numeric', 'gt:0', 'max:9999999999999.99'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
