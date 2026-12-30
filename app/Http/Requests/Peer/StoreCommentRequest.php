<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'commentable_type' => ['required', Rule::in(['answer', 'group_post'])],
            'commentable_id' => ['required', 'integer', 'min:1'],
            'body' => ['required', 'string', 'max:1000', new SafePeerText],
        ];
    }
}
