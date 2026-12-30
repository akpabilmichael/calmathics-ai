<?php

namespace App\Http\Requests\Peer;

use App\Enums\Peer\ShsLevel;
use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdatePeerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'display_name' => trim((string) $this->input('display_name')),
        ]);
    }

    public function rules(): array
    {
        $isTeacher = $this->user()?->role === 'teacher';

        $rules = [
            'display_name' => ['required', 'string', 'min:2', 'max:60', 'regex:/^[\pL\s\'.-]+$/u'],
            'bio' => ['nullable', 'string', 'max:'.config('peer.bio_max', 500), new SafePeerText],
            'school_id' => ['nullable', 'integer', Rule::exists('schools', 'id')->where('is_active', true)],
            'region_id' => ['nullable', 'integer', Rule::exists('regions', 'id')->where('is_active', true)],
            'availability_days' => ['nullable', 'array'],
            'availability_days.*' => [Rule::in(array_keys(config('peer.availability.days', [])))],
            'availability_times' => ['nullable', 'array'],
            'availability_times.*' => [Rule::in(array_keys(config('peer.availability.times', [])))],
        ];

        if (! $isTeacher) {
            $rules['shs_level'] = ['required', Rule::enum(ShsLevel::class)];
            $rules['academic_programme_id'] = [
                'nullable',
                'required_unless:shs_level,pre_shs',
                'integer',
                Rule::exists('academic_programmes', 'id')->where('is_active', true),
            ];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (! $this->filled('school_id') && ! $this->filled('region_id')) {
                $validator->errors()->add('region_id', 'Choose your region or your school.');
            }
        });
    }
}
