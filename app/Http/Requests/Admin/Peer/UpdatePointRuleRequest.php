<?php

namespace App\Http\Requests\Admin\Peer;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePointRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:120'],
            'points' => ['required', 'integer', 'between:-1000,1000'],
            'daily_cap' => ['nullable', 'integer', 'between:1,100'],
            'is_active' => ['boolean'],
        ];
    }
}
