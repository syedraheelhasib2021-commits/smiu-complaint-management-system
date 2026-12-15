<?php

namespace App\Http\Requests\Admin;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateComplaintStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $complaint = $this->route('complaint');

        return $complaint instanceof Complaint
            && Gate::allows('updateStatus', $complaint);
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::enum(ComplaintStatus::class),
            ],

            'expected_status' => [
                'required',
                Rule::enum(ComplaintStatus::class),
            ],

            'notes' => [
                'nullable',
                'required_if:status,resolved,rejected',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' =>
                'Please select a new complaint status.',

            'notes.required_if' =>
                'Please provide a reason when resolving or rejecting a complaint.',

            'notes.max' =>
                'Status notes cannot exceed 1000 characters.',
        ];
    }
}