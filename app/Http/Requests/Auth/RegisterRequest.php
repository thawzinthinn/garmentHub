<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'in:business_owner,supplier,employee'],
            'business_owner_id' => [
                'required_if:account_type,employee',
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(function ($query): void {
                    $query->where('account_type', 'business_owner')
                        ->orWhereIn(
                            'id',
                            DB::table('model_has_roles as assignments')
                                ->join('roles', 'roles.id', '=', 'assignments.role_id')
                                ->where('assignments.model_type', User::class)
                                ->where('roles.name', 'business_owner')
                                ->select('assignments.model_id')
                        );
                }),
            ],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'],
            'terms' => ['accepted'],
            'recaptcha_token' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The Name field is required.',
            'email.required' => 'The Email field is required.',
            'password.required' => 'The Password field is required.',
            'password_confirmation.required' => 'The Confirm Password field is required.',
            'terms.accepted' => 'You must agree to the Terms and Conditions.',
            'business_owner_id.required_if' => 'Select the business owner you will work for.',
            'business_owner_id.exists' => 'Select a valid business owner account.',
        ];
    }
}
