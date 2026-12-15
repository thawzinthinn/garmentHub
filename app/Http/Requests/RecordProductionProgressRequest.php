<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RecordProductionProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view production tasks')
            && $this->user()?->can('record material usage');
    }

    public function rules(): array
    {
        return [
            'work_date' => ['nullable', 'date', 'after_or_equal:today', 'required_with:quantity_completed'],
            'quantity_completed' => ['nullable', 'integer', 'min:1'],
            'used_on' => ['nullable', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'material_usage' => ['nullable', 'array'],
            'material_usage.*' => ['nullable', 'numeric', 'min:0'],
            'stock_material' => ['nullable', 'array'],
            'stock_material.*' => ['nullable', 'integer'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $usage = collect($this->input('material_usage', []))
                ->contains(fn ($quantity): bool => is_numeric($quantity) && (float) $quantity > 0);

            if (! $usage && ! $this->filled('quantity_completed')) {
                $validator->errors()->add('quantity_completed', 'Enter a daily output or at least one material quantity.');
            }

            if ($usage && ! $this->filled('used_on')) {
                $validator->errors()->add('used_on', 'Choose the date the materials were used.');
            }
        });
    }
}
