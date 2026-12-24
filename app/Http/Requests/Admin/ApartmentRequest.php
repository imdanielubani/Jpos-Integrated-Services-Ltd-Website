<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Media\PhotoInput;
use App\Models\Apartment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class ApartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('apartments.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('name'))),
            'featured' => $this->boolean('featured'),
            'verified' => $this->boolean('verified'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $apartment = $this->route('apartment');
        $money = ['nullable', 'integer', 'min:0', 'max:1000000000'];

        return [
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'alpha_dash', Rule::unique(Apartment::class)->ignore($apartment)->withoutTrashed()],
            'status' => ['required', Rule::in(array_keys(Apartment::STATUSES))],
            'featured' => ['boolean'],
            'verified' => ['boolean'],
            'city_key' => ['required', Rule::in(array_keys(config('jpos.locations')))],
            'area' => ['nullable', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:400'],
            'description' => ['required', 'string', 'max:8000'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:20'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:20'],
            'max_guests' => ['nullable', 'integer', 'min:1', 'max:'.config('jpos.apartments.max_guests', 10) * 3],
            'key_amenity' => ['nullable', 'string', 'max:120'],
            'amenities' => ['nullable', 'string', 'max:4000'],
            'house_rules' => ['nullable', 'string', 'max:4000'],
            'nightly_rate' => $money,
            'weekly_rate' => $money,
            'monthly_rate' => $money,
            'cleaning_fee' => $money,
            'caution_deposit' => $money,
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'video_url' => ['nullable', 'url:https', 'max:300'],
            'whatsapp_message' => ['nullable', 'string', 'max:500', 'regex:/\{apartment\}/'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ...PhotoInput::rules(),
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'slug.unique' => 'Another apartment already uses this web address.',
            'whatsapp_message.regex' => 'Keep {apartment} in the message so the team knows which apartment it is.',
        ];
    }
}
