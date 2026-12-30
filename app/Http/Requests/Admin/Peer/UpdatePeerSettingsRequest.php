<?php

namespace App\Http\Requests\Admin\Peer;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePeerSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'school_verification_required_for_mentors' => $this->boolean('school_verification_required_for_mentors'),
            'feature_mentor_applications' => $this->boolean('feature_mentor_applications'),
            'feature_public_discussions' => $this->boolean('feature_public_discussions'),
        ]);
    }

    public function rules(): array
    {
        return [
            'minimum_age' => ['required', 'integer', 'min:10', 'max:25'],
            'guardian_consent_age' => ['required', 'integer', 'min:12', 'max:21', 'gte:minimum_age'],
            'conduct_policy_version' => ['required', 'string', 'max:40'],
            'default_max_mentees' => ['required', 'integer', 'min:1', 'max:20'],
            'request_expiry_days' => ['required', 'integer', 'min:1', 'max:30'],
            'auto_hide_report_threshold' => ['required', 'integer', 'min:1', 'max:10'],
            'school_verification_required_for_mentors' => ['boolean'],
            'feature_mentor_applications' => ['boolean'],
            'feature_public_discussions' => ['boolean'],
        ];
    }
}
