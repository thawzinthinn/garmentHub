<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Illuminate\Support\Facades\DB;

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
            'configurations' => ['required', 'array', 'min:1'],
            'configurations.*.size' => ['nullable', 'string', 'max:80'],
            'configurations.*.color' => ['nullable', 'string', 'max:80'],
            'configurations.*.quantity' => ['required', 'integer', 'min:1'],
            'configurations.*.materials' => ['required', 'array', 'min:1'],
            'configurations.*.materials.*.raw_material_id' => ['required', 'integer', 'exists:raw_materials,id'],
            'configurations.*.materials.*.quantity' => ['required', 'numeric', 'gt:0'],
            'configurations.*.materials.*.unit' => ['required', 'string', 'max:30'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'expected_completion_date' => ['required', 'date', 'after_or_equal:start_date'],
            'instructions' => ['nullable', 'string', 'max:10000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $requested = [];
            foreach ((array) $this->input('configurations', []) as $configurationIndex => $configuration) {
                foreach ((array) ($configuration['materials'] ?? []) as $materialIndex => $material) {
                    $id = (int) ($material['raw_material_id'] ?? 0);
                    $field = "configurations.{$configurationIndex}.materials.{$materialIndex}.quantity";
                    $stock = DB::table('raw_materials')->where('id', $id)
                        ->where('business_owner_id', (int) $this->user()?->getKey())->value('total_stock');
                    if ($stock === null) {
                        $validator->errors()->add("configurations.{$configurationIndex}.materials.{$materialIndex}.raw_material_id", 'Choose a raw material owned by this business.');
                        continue;
                    }
                    $requested[$id] = ($requested[$id] ?? 0) + (float) ($material['quantity'] ?? 0);
                    if ($requested[$id] > (float) $stock + 0.0001) {
                        $validator->errors()->add($field, 'Required quantity exceeds available raw material stock (' . number_format((float) $stock, 3) . ' available).');
                    }
                }
            }
        });
    }
}
