<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isActive() === true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge([
                'email' => Str::lower(
                    trim($this->input('email'))
                ),
            ]);
        }
    }

    public function rules(): array
    {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',

                Rule::unique('users', 'email')
                    ->ignore($this->user()->id),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:25',
                'regex:/^[0-9+\s().-]+$/',
            ],

            'current_password' => [
                'required',
                'string',
                'current_password',
            ],
        ];

        if ($this->user()->isStudent()) {
            $rules['department'] = [
                'required',
                'string',
                'max:100',
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'email.unique' =>
                'This email address is already being used.',

            'current_password.current_password' =>
                'Your current password is incorrect.',
        ];
    }
}