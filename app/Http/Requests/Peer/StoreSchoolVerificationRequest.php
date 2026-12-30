<?php

namespace App\Http\Requests\Peer;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'evidence' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:'.config('peer.verification_max_kb', 2048),
            ],
            'method' => ['nullable', 'in:document'],
        ];
    }

    public function messages(): array
    {
        return [
            'evidence.required' => 'Upload a school document so we can verify your school.',
            'evidence.mimes' => 'Upload a JPG, PNG or PDF file.',
            'evidence.max' => 'The file must be 2 MB or smaller.',
        ];
    }
}
