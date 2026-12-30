<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMentoringRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'subject_id' => ['required', 'integer', Rule::exists('curriculum_subjects', 'id')->where('is_active', true)],
            'topic' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:20', 'max:1000', new SafePeerText],
            'preferred_format' => ['nullable', Rule::in(['one_to_one', 'group'])],
            'preferred_times' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'message.min' => 'Explain what you need help with in at least 20 characters.',
        ];
    }
}
