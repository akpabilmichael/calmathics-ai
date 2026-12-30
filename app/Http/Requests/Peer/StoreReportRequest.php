<?php

namespace App\Http\Requests\Peer;

use App\Enums\Peer\ReportCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'reportable_type' => ['required', Rule::in([
                'user', 'session', 'message', 'group', 'group_post', 'question', 'answer', 'comment',
            ])],
            'reportable_id' => ['required', 'integer', 'min:1'],
            'category' => ['required', Rule::enum(ReportCategory::class)],
            'details' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
