<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use App\Services\Peer\MentoringSessionService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMentoringSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'agenda' => ['nullable', 'string', 'max:2000', new SafePeerText],
            'scheduled_start_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', Rule::in(MentoringSessionService::DURATIONS)],
            'format' => ['nullable', Rule::in(['one_to_one', 'group'])],
        ];
    }
}
