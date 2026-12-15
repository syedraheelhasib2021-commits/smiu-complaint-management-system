<?php

namespace App\Http\Requests;

use App\Enums\ComplaintPriority;
use App\Models\Complaint;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        $complaint = $this->route('complaint');

        if ($complaint instanceof Complaint) {
            return Gate::allows('update', $complaint);
        }

        return Gate::allows('create', Complaint::class);
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where(
                        fn (Builder $query) =>
                            $query->where('is_active', true)
                    ),
            ],

            'title' => [
                'required',
                'string',
                'min:5',
                'max:200',
            ],

            'description' => [
                'required',
                'string',
                'min:20',
                'max:5000',
            ],

            'priority' => [
                'required',
                Rule::enum(ComplaintPriority::class),
            ],

            'attachments' => [
                'nullable',
                'array',
                'max:5',
            ],

            'attachments.*' => [
                'bail',
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'extensions:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' =>
                'Please select a complaint category.',

            'category_id.exists' =>
                'Please select an active complaint category.',

            'title.required' =>
                'Please enter a complaint title.',

            'title.min' =>
                'The complaint title must contain at least 5 characters.',

            'description.required' =>
                'Please describe your complaint.',

            'description.min' =>
                'Please provide at least 20 characters of complaint information.',

            'description.max' =>
                'The complaint description cannot exceed 5000 characters.',

            'priority.required' =>
                'Please select a priority level.',

            'attachments.max' =>
                'You may upload a maximum of five attachments.',

            'attachments.*.mimes' =>
                'Attachments must be JPG, JPEG, PNG or PDF files.',

            'attachments.*.extensions' =>
                'The attachment filename must use an allowed extension.',

            'attachments.*.max' =>
                'Each attachment must not exceed 5 MB.',

            'attachments.*.uploaded' =>
                'An attachment could not be uploaded. Check the file size.',
        ];
    }
}