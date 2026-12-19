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
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'district_id' => [
                'required', 'integer',
                Rule::exists('districts', 'id')->where('state_id', $this->input('state_id')),
            ],
            'township_id' => [
                'required', 'integer',
                Rule::exists('townships', 'id')->where('district_id', $this->input('district_id')),
            ],
            'ward_id' => [
                'required', 'integer',
                Rule::exists('wards', 'id')->where('township_id', $this->input('township_id')),
            ],
            'address_details' => ['required', 'string', 'max:350'],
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
            'items.*.specifications' => ['nullable', 'string'],
        ];
    }
}
