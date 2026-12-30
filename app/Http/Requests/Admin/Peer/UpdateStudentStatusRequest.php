<?php

namespace App\Http\Requests\Admin\Peer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['restrict', 'suspend', 'reinstate'])],
            'reason' => ['required', 'string', 'max:1000'],
        ];
    }
}
