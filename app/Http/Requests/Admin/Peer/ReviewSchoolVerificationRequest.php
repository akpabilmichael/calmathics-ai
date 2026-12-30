<?php

namespace App\Http\Requests\Admin\Peer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewSchoolVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'review_notes' => ['nullable', 'string', 'max:1000', 'required_if:decision,rejected'],
        ];
    }

    public function messages(): array
    {
        return [
            'review_notes.required_if' => 'Explain why the verification was not accepted.',
        ];
    }
}
