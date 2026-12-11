<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view customers') ?? false;
    }

    public function rules(): array
    {
        $creating = $this->isMethod('POST');
        $customerCodeRule = Rule::unique('customers', 'customer_code')
            ->where('business_id', $this->user()?->businesses()->value('id'));

        if ($this->route('id')) {
            $customerCodeRule->ignore($this->route('id'));
        }

        return [
            'customer_name' => [$creating ? 'required' : 'sometimes', 'string', 'max:180'],
            'customer_code' => ['nullable', 'string', 'max:50', $customerCodeRule],
            'company_name' => ['nullable', 'string', 'max:180'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => [$creating ? 'required' : 'sometimes', Rule::in(['active', 'inactive'])],
            'notes' => ['nullable', 'string'],
        ];
    }
}
