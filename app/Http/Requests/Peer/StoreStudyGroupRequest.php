<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudyGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', new SafePeerText],
            'subject_id' => ['required', 'integer', Rule::exists('curriculum_subjects', 'id')->where('is_active', true)],
            'description' => ['required', 'string', 'max:2000', new SafePeerText],
            'objectives' => ['nullable', 'string', 'max:2000', new SafePeerText],
            'visibility' => ['nullable', Rule::in(['public', 'invite_only'])],
            'max_members' => ['nullable', 'integer', 'between:5,50'],
            'meeting_schedule' => ['nullable', 'string', 'max:255', new SafePeerText],
        ];
    }
}
