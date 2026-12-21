<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ColorsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage material listings') ?? false;
    }

    public function rules(): array
    {
        return [
            'color_name' => [
                'required',
                'string',
                'max:100',
            ],
            'color_code' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }
}
