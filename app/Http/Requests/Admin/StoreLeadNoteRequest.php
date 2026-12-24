<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\LeadNote;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreLeadNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('leads.manage');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'kind' => ['required', Rule::in(array_keys(LeadNote::KINDS))],
            'body' => ['required', 'string', 'max:4000'],
        ];
    }
}
