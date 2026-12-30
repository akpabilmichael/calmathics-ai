<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;

class StoreSessionMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:1', 'max:2000', new SafePeerText],
        ];
    }
}
