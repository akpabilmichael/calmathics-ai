<?php

namespace App\Http\Requests\Peer;

use Illuminate\Foundation\Http\FormRequest;

class SubmitMentorAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'answers' => ['required', 'array'],
            'answers.*' => ['nullable', 'string', 'max:10'],
        ];
    }
}
