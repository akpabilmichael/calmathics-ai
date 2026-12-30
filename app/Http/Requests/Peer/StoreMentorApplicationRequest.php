<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMentorApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'motivation' => ['nullable', 'string', 'max:2000', new SafePeerText],
            'academic_strengths' => ['nullable', 'string', 'max:2000', new SafePeerText],
            'experience' => ['nullable', 'string', 'max:1000', new SafePeerText],
            'subjects' => ['required', 'array', 'min:1', 'max:3'],
            'subjects.*' => ['integer', 'distinct', Rule::exists('curriculum_subjects', 'id')->where('is_active', true)],
            'availability_days' => ['nullable', 'array'],
            'availability_days.*' => [Rule::in(array_keys(config('peer.availability.days', [])))],
            'availability_times' => ['nullable', 'array'],
            'availability_times.*' => [Rule::in(array_keys(config('peer.availability.times', [])))],
            'mentor_conduct' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'subjects.max' => 'Choose no more than three subjects so you can focus your mentoring.',
            'mentor_conduct.accepted' => 'Please confirm that you accept the mentor responsibilities and safeguarding rules.',
        ];
    }
}
