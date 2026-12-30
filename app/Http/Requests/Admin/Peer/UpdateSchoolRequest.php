<?php

namespace App\Http\Requests\Admin\Peer;

use App\Enums\Peer\SchoolGender;
use App\Enums\Peer\SchoolOwnership;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSchoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'is_active' => $this->boolean('is_active'),
            'is_verified' => $this->boolean('is_verified'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('schools', 'name')
                    ->where(fn ($query) => $query->where('region_id', $this->integer('region_id')))
                    ->ignore(is_object($this->route('school')) ? $this->route('school')->getKey() : null),
            ],
            'region_id' => ['required', 'integer', Rule::exists('regions', 'id')],
            'district' => ['nullable', 'string', 'max:255'],
            'ownership' => ['nullable', Rule::enum(SchoolOwnership::class)],
            'gender' => ['nullable', Rule::enum(SchoolGender::class)],
            'is_active' => ['boolean'],
            'is_verified' => ['boolean'],
        ];
    }
}
