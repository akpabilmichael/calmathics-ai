<?php

namespace App\Http\Requests\Peer;

use App\Enums\Peer\GoalTargetType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLearningGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'subject_id' => ['nullable', 'integer', Rule::exists('curriculum_subjects', 'id')],
            'target_type' => ['required', Rule::enum(GoalTargetType::class)],
            'target_value' => ['required', 'integer', 'between:1,1000'],
            'current_value' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}
