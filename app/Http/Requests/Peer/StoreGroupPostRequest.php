<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGroupPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->peerProfile !== null;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:3000', new SafePeerText],
            'type' => ['nullable', Rule::in(['discussion', 'announcement', 'resource'])],
        ];
    }
}
