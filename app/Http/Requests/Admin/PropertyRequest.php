<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Content\PropertyRepository;
use App\Media\PhotoInput;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class PropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('properties.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title'))),
            'featured' => $this->boolean('featured'),
            'verified' => $this->boolean('verified'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'alpha_dash', 'max:160', Rule::unique(Property::class)->ignore($this->route('property'))->withoutTrashed()],
            'type' => ['required', Rule::in(array_keys(PropertyRepository::TYPES))],
            'status' => ['required', Rule::in(array_keys(Property::STATUSES))],
            'featured' => ['boolean'],
            'verified' => ['boolean'],
            'city_key' => ['required', Rule::in(array_keys(config('jpos.locations')))],
            'area' => ['nullable', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:400'],
            'description' => ['required', 'string', 'max:8000'],
            'price' => ['nullable', 'integer', 'min:0', 'max:1000000000000'],
            'price_period' => ['nullable', Rule::in(['year', 'month'])],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'size_sqm' => ['nullable', 'integer', 'min:1', 'max:10000000'],
            'features' => ['nullable', 'string', 'max:4000'],
            'title_document' => ['nullable', 'string', 'max:160'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'floor_plan' => ['nullable', 'url', 'max:300'],
            'brochure' => ['nullable', 'url', 'max:300'],
            'listed_at' => ['nullable', 'date_format:Y-m-d'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ...PhotoInput::rules(),
        ];
    }
}
