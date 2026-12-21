<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierMaterialListingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage material listings') ?? false;
    }

    public function rules(): array
    {
        $creating = $this->isMethod('POST');

        return [
            'material_name' => [$creating ? 'required' : 'sometimes', 'string', 'max:180'],
            'material_code' => [$creating ? 'required' : 'sometimes', 'string', 'max:50'],
            'material_category_id' => [$creating ? 'required' : 'sometimes', 'integer', 'exists:material_categories,id'],
            'measurement_unit_id' => [$creating ? 'required' : 'sometimes', 'integer', 'exists:measurement_units,id'],
            'material_description' => ['nullable', 'string'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'minimum_order_quantity' => [$creating ? 'required' : 'sometimes', 'numeric', 'min:0'],
            'availability_status_id' => ['required', 'integer', 'exists:master_data_items,id'],
            'listing_description' => ['nullable', 'string'],
            'colors' => ['sometimes', 'array'],
            'colors.*' => ['integer', 'distinct', 'exists:colors,id'],
            'photos' => ['sometimes', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_photo_ids' => ['sometimes', 'array'],
            'remove_photo_ids.*' => ['integer', 'distinct'],
        ];
    }
}
