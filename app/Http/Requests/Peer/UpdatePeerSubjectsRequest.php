<?php

namespace App\Http\Requests\Peer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePeerSubjectsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'subject_interests' => ['required', 'array', 'min:1', 'max:6'],
            'subject_interests.*' => ['integer', 'distinct', Rule::exists('curriculum_subjects', 'id')->where('is_active', true)],
            'learning_needs' => ['nullable', 'array', 'max:6'],
            'learning_needs.*' => ['integer', 'distinct', Rule::exists('curriculum_subjects', 'id')->where('is_active', true)],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_interests.required' => 'Choose at least one subject you are interested in.',
        ];
    }
}
