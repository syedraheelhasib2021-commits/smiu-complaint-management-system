<?php

namespace App\Http\Requests\Admin;

use App\Enums\ComplaintStatus;
use App\Enums\ComplaintPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user
            && $user->isAdmin()
            && $user->isActive();
    }

    public function rules(): array
    {
        $endDateRules = [
            'nullable',
            'date_format:Y-m-d',
        ];

        if ($this->filled('from_date')) {
            $endDateRules[] = 'after_or_equal:from_date';
        }

        return [
            'from_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'to_date' => $endDateRules,

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    ...ComplaintStatus::values(),
                    'withdrawn',
                ]),
            ],

            'priority' => [
                'nullable',
                Rule::enum(ComplaintPriority::class),
            ],

            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'from_date.date_format' =>
                'Please enter a valid starting date.',

            'to_date.date_format' =>
                'Please enter a valid ending date.',

            'to_date.after_or_equal' =>
                'The ending date must be on or after the starting date.',

            'category_id.exists' =>
                'The selected complaint category does not exist.',

            'status.in' =>
                'Please select a valid complaint status.',

            'priority.enum' =>
                'Please select a valid priority.',

            'search.max' =>
                'The search term cannot exceed 100 characters.',
        ];
    }
}