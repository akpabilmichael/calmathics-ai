<?php

namespace App\Http\Requests\Admin\Peer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGroupStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['activate', 'archive', 'suspend'])],
            'reason' => ['nullable', 'string', 'max:1000', 'required_if:decision,suspend'],
        ];
    }
}
