<?php

namespace App\Http\Requests\Admin\Peer;

use App\Enums\Peer\BadgeCriteria;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBadgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'key' => mb_strtolower(trim((string) $this->input('key'))),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'key' => ['required', 'alpha_dash', 'max:80', Rule::unique('peer_badges', 'key')],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:50'],
            'criteria_type' => ['required', Rule::enum(BadgeCriteria::class)],
            'criteria_value' => ['required', 'integer', 'between:1,100000'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'],
        ];
    }
}
