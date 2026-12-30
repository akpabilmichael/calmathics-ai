<?php

namespace App\Http\Requests\Admin\Peer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewMentorApplicationSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'override_school_verification' => $this->boolean('override_school_verification'),
        ]);
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'score' => ['nullable', 'numeric', 'between:0,100'],
            'notes' => ['nullable', 'string', 'max:2000', 'required_if:decision,rejected'],
            'override_school_verification' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required_if' => 'Explain why the subject was not approved.',
        ];
    }
}
