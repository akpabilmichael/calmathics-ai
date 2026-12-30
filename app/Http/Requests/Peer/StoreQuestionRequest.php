<?php

namespace App\Http\Requests\Peer;

use App\Enums\Peer\DiscussionType;
use App\Rules\Peer\SafePeerText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('type')) {
            $this->merge(['type' => DiscussionType::Question->value]);
        }
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(DiscussionType::class)],
            'body' => ['nullable', 'string', 'max:3000', 'required_without:image', new SafePeerText],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required_without' => 'Write something or add a picture before posting.',
            'image.image' => 'Please upload a valid picture.',
            'image.mimes' => 'Pictures must be JPG, PNG or WebP.',
            'image.max' => 'Pictures must be 5 MB or smaller.',
        ];
    }
}
