<?php

namespace App\Http\Requests\Admin\Peer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResolveReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['resolved', 'dismissed'])],
            'notes' => ['nullable', 'string', 'max:2000', 'required_if:decision,resolved'],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required_if' => 'Record what action was taken before resolving the report.',
        ];
    }
}
