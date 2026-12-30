<?php

namespace App\Http\Requests\Admin\Peer;

use App\Enums\Peer\CertificateType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IssueCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', Rule::exists('peer_profiles', 'user_id')],
            'type' => ['required', Rule::enum(CertificateType::class)],
            'title' => ['nullable', 'string', 'max:160'],
            'period_start' => ['nullable', 'date'],
            'period_end' => [
                'nullable',
                'date',
                Rule::when($this->filled('period_start'), ['after_or_equal:period_start']),
            ],
            'sessions_count' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ];
    }
}
