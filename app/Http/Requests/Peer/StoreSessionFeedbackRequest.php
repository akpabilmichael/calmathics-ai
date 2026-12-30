<?php

namespace App\Http\Requests\Peer;

use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;

class StoreSessionFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'helpful' => $this->boolean('helpful'),
        ]);
    }

    public function rules(): array
    {
        return [
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'helpful' => ['boolean'],
            'comments' => ['nullable', 'string', 'max:1000', new SafePeerText],
        ];
    }
}
