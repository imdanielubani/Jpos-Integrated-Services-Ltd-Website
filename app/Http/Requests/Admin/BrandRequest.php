<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Media\PhotoInput;
use App\Models\Brand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class BrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('spirits.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('name'))),
            'featured' => $this->boolean('featured'),
            'image' => $this->input('photos.0.src'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'alpha_dash', 'max:160', Rule::unique(Brand::class)->ignore($this->route('brand'))->withoutTrashed()],
            'status' => ['required', Rule::in(array_keys(Brand::STATUSES))],
            'featured' => ['boolean'],
            'house' => ['nullable', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:60'],
            'style' => ['nullable', 'string', 'max:160'],
            'abv' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sizes' => ['nullable', 'string', 'max:400'],
            'origin' => ['nullable', 'string', 'max:160'],
            'story' => ['nullable', 'string', 'max:4000'],
            'tasting_notes' => ['nullable', 'string', 'max:2000'],
            'serving' => ['nullable', 'string', 'max:2000'],
            'awards' => ['nullable', 'string', 'max:2000'],
            'trade_use' => ['nullable', 'string', 'max:1000'],
            'spec_sheet' => ['nullable', 'url', 'max:300'],
            'source' => ['nullable', 'url:https', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ...PhotoInput::rules('photos', 1),
            'image' => ['nullable', 'string'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['abv' => 'strength (ABV)'];
    }
}
