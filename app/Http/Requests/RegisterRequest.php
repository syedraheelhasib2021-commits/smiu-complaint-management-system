<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $values = [];

        if (is_string($this->input('email'))) {
            $values['email'] = Str::lower(
                trim($this->input('email'))
            );
        }

        if (is_string($this->input('student_id'))) {
            $values['student_id'] = Str::upper(
                trim($this->input('student_id'))
            );
        }

        $this->merge($values);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'student_id' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9\/-]+$/',
                'unique:users,student_id',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'department' => [
                'required',
                'string',
                'max:100',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:25',
                'regex:/^[0-9+\s().-]+$/',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                'max:72',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),

                function (
                    string $attribute,
                    mixed $value,
                    Closure $fail
                ): void {
                    if (
                        is_string($value)
                        && strlen($value) > 72
                    ) {
                        $fail(
                            'The password must not exceed 72 bytes.'
                        );
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' =>
                'Please enter your student ID.',

            'student_id.unique' =>
                'This student ID is already registered.',

            'student_id.regex' =>
                'Use letters, numbers, hyphens or slashes in your student ID.',

            'email.unique' =>
                'This email address is already registered.',

            'password.confirmed' =>
                'The password confirmation does not match.',
        ];
    }
}