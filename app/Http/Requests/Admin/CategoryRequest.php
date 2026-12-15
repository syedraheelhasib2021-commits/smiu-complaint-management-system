<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()
            && $this->user()->isAdmin()
            && $this->user()->isActive();
    }

    public function rules(): array
    {
        $uniqueName = Rule::unique(
            'categories',
            'name'
        );

        if ($this->route('category')) {

            $uniqueName->ignore(
                $this->route('category')->id
            );
        }

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                $uniqueName,
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' =>
                'A complaint category with this name already exists.',
        ];
    }
}