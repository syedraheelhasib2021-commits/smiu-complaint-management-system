<?php

namespace App\Http\Requests\Admin;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreComplaintResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $complaint = $this->route('complaint');

        return $complaint instanceof Complaint
            && Gate::allows('respond', $complaint);
    }

    public function rules(): array
    {
        return [
            'message' => [
                'required',
                'string',
                'min:5',
                'max:3000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' =>
                'Please enter a response.',

            'message.min' =>
                'The response must contain at least 5 characters.',

            'message.max' =>
                'The response cannot exceed 3000 characters.',
        ];
    }
}