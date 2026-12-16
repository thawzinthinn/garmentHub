<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductionPlansRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view manufacturing') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'integer', 'exists:users,id'],
            'product_name' => ['required', 'string', 'max:180'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'expected_completion_date' => ['required', 'date', 'after_or_equal:start_date'],
            'materials' => ['nullable', 'array'],
            'materials.*.raw_material_id' => ['required', 'integer', 'exists:raw_materials,id'],
            'materials.*.quantity' => ['required', 'numeric', 'gt:0'],
            'materials.*.unit' => ['required', 'string', 'max:30'],
            'instructions' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
