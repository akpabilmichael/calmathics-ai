<?php

namespace App\Http\Requests\Peer;

use App\Enums\Peer\ShsLevel;
use App\Rules\Peer\MinimumAge;
use App\Rules\Peer\SafePeerText;
use App\Rules\Peer\ValidHandle;
use App\Services\Peer\PeerSettings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'display_name' => trim((string) $this->input('display_name')),
            'handle' => mb_strtolower(trim((string) $this->input('handle'))),
            'request_school' => $this->boolean('request_school'),
            'guardian_consent' => $this->boolean('guardian_consent'),
        ]);
    }

    public function rules(): array
    {
        $isTeacher = $this->user()?->role === 'teacher';

        $rules = [
            'display_name' => ['required', 'string', 'min:2', 'max:60', 'regex:/^[\pL\s\'.-]+$/u'],
            'handle' => ['required', 'string', new ValidHandle, Rule::unique('peer_profiles', 'handle')],
            'bio' => ['nullable', 'string', 'max:'.config('peer.bio_max', 500), new SafePeerText],
            'school_id' => ['nullable', 'integer', Rule::exists('schools', 'id')->where('is_active', true)],
            'request_school' => ['boolean'],
            'proposed_school_name' => ['nullable', 'required_if:request_school,1', 'string', 'max:255', new SafePeerText],
            'proposed_school_district' => ['nullable', 'string', 'max:255'],
            'region_id' => ['nullable', 'integer', Rule::exists('regions', 'id')->where('is_active', true)],
            'availability_days' => ['nullable', 'array'],
            'availability_days.*' => [Rule::in(array_keys(config('peer.availability.days', [])))],
            'availability_times' => ['nullable', 'array'],
            'availability_times.*' => [Rule::in(array_keys(config('peer.availability.times', [])))],
            'subject_interests' => ['required', 'array', 'min:1', 'max:6'],
            'subject_interests.*' => ['integer', 'distinct', Rule::exists('curriculum_subjects', 'id')->where('is_active', true)],
            'learning_needs' => ['nullable', 'array', 'max:6'],
            'learning_needs.*' => ['integer', 'distinct', Rule::exists('curriculum_subjects', 'id')->where('is_active', true)],
            'guardian_name' => ['nullable', 'string', 'max:120'],
            'guardian_relationship' => ['nullable', 'string', 'max:50'],
            'guardian_contact' => ['nullable', 'string', 'max:120'],
            'guardian_consent' => ['boolean'],
            'conduct' => ['accepted'],
        ];

        if (! $isTeacher) {
            $rules['shs_level'] = ['required', Rule::enum(ShsLevel::class)];
            $rules['academic_programme_id'] = [
                'nullable',
                'required_unless:shs_level,pre_shs',
                'integer',
                Rule::exists('academic_programmes', 'id')->where('is_active', true),
            ];
            $rules['date_of_birth'] = ['required', 'date', 'before:today', 'after:1900-01-01', new MinimumAge];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $isTeacher = $this->user()?->role === 'teacher';

            if ($this->boolean('request_school') && $this->filled('school_id')) {
                $validator->errors()->add(
                    'request_school',
                    'Choose an existing school or request a new school, not both.'
                );
            }

            if (! $this->filled('school_id') && ! $this->boolean('request_school') && ! $this->filled('region_id')) {
                $validator->errors()->add('region_id', 'Choose your region or your school.');
            }

            if ($this->boolean('request_school') && ! $this->filled('region_id')) {
                $validator->errors()->add('region_id', 'Choose the region for the school you are requesting.');
            }

            if ($isTeacher) {
                return;
            }

            $dateOfBirth = $this->input('date_of_birth');

            if (! $dateOfBirth) {
                return;
            }

            try {
                $age = Carbon::parse((string) $dateOfBirth)->age;
            } catch (\Throwable) {
                return;
            }

            $consentAge = app(PeerSettings::class)->guardianConsentAge();

            if ($age >= $consentAge) {
                return;
            }

            if (! $this->filled('guardian_name')) {
                $validator->errors()->add('guardian_name', 'A parent or guardian name is required because you are under 18.');
            }

            if (! $this->filled('guardian_relationship')) {
                $validator->errors()->add('guardian_relationship', 'Tell us how this guardian is related to you.');
            }

            if (! $this->filled('guardian_contact')) {
                $validator->errors()->add('guardian_contact', 'A guardian phone number or email is required.');
            }

            if (! $this->boolean('guardian_consent')) {
                $validator->errors()->add('guardian_consent', 'Your parent or guardian must give consent before you join.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'conduct.accepted' => 'Please accept the Peer Learning conduct and safeguarding rules.',
            'subject_interests.required' => 'Choose at least one subject you are interested in.',
            'academic_programme_id.required_unless' => 'Choose your academic programme, or select Pre-SHS.',
        ];
    }
}
