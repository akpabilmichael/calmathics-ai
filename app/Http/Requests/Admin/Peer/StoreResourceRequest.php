<?php

namespace App\Http\Requests\Admin\Peer;

use App\Enums\Peer\ResourceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_approved' => $this->boolean('is_approved'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', Rule::enum(ResourceType::class)],
            'url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/[^\s]+|\/[^\s]*)$/i'],
            'curriculum_subject_id' => ['nullable', 'integer', Rule::exists('curriculum_subjects', 'id')],
            'curriculum_content_id' => ['nullable', 'integer', Rule::exists('curriculum_contents', 'id')],
            'is_approved' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'url.regex' => 'Use a full http(s) link or an internal path beginning with /.',
        ];
    }
}
