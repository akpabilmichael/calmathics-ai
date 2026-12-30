<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSchoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'proposed_name' => trim((string) $this->input('proposed_name')),
        ]);
    }

    public function rules(): array
    {
        return [
            'proposed_name' => ['required', 'string', 'max:255', new SafePeerText],
            'region_id' => ['required', 'integer', Rule::exists('regions', 'id')->where('is_active', true)],
            'district' => ['nullable', 'string', 'max:255'],
        ];
    }
}
