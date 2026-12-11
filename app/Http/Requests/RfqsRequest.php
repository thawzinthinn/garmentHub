<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RfqsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view rfqs') ?? false;
    }

    public function rules(): array
    {
        $businessRule = Rule::exists('businesses', 'id')
            ->where('owner_user_id', $this->user()?->getAuthIdentifier());

        return [
            'business_id' => ['nullable', 'integer', $businessRule],
            'quotation_deadline' => ['required', 'date', 'after_or_equal:today'],
            'required_date' => ['required', 'date', 'after_or_equal:quotation_deadline'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'payment_preference' => [
                'required',
                'string',
                Rule::in([
                    'payment_on_delivery',
                    'full_advance',
                    'partial_advance',
                    'credit',
                    'custom',
                ]),
            ],
            'notes' => ['nullable', 'string'],
            'items' => [$this->isMethod('POST') ? 'required' : 'sometimes', 'array', 'min:1'],
            'items.*.listing_id' => [
                'required',
                'integer',
                'distinct',
                'exists:supplier_material_listings,id',
            ],
            'items.*.requested_quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.measurement_unit_id' => ['required', 'integer', 'exists:measurement_units,id'],
            'items.*.specifications' => ['nullable', 'string'],
        ];
    }
}
