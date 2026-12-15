<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isActive() === true;
    }

    public function rules(): array
    {
        return [
            'current_password' => [
                'required',
                'string',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                'different:current_password',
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
            'current_password.current_password' =>
                'Your current password is incorrect.',

            'password.confirmed' =>
                'The new password confirmation does not match.',

            'password.different' =>
                'Your new password must differ from your current password.',
        ];
    }
}