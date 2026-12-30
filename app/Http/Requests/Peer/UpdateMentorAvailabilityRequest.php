<?php

namespace App\Http\Requests\Peer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMentorAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'availability_days' => ['nullable', 'array'],
            'availability_days.*' => [Rule::in(array_keys(config('peer.availability.days', [])))],
            'availability_times' => ['nullable', 'array'],
            'availability_times.*' => [Rule::in(array_keys(config('peer.availability.times', [])))],
        ];
    }
}
