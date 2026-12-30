<?php

namespace App\Http\Requests\Peer;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuardianConsentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'guardian_consent' => $this->boolean('guardian_consent'),
        ]);
    }

    public function rules(): array
    {
        return [
            'guardian_name' => ['required', 'string', 'max:120'],
            'guardian_relationship' => ['required', 'string', 'max:50'],
            'guardian_contact' => ['required', 'string', 'max:120'],
            'guardian_consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'guardian_consent.accepted' => 'Your parent or guardian must give consent before you continue.',
        ];
    }
}
