<?php

declare(strict_types=1);

namespace App\Http\Requests\Spirits;

use App\Content\BrandRepository;

final class QuoteRequest extends TradeFormRequest
{
    public const FREQUENCIES = [
        'once' => 'One order',
        'monthly' => 'Monthly',
        'weekly' => 'Weekly',
        'unsure' => 'Not sure yet',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function fields(): array
    {
        $slugs = app(BrandRepository::class)->all()->pluck('slug')->implode(',');

        return [
            ...$this->contactFields(),
            'business_type' => ['required', 'in:'.implode(',', array_keys(self::BUSINESS_TYPES))],
            'brands' => ['required', 'array', 'min:1'],
            'brands.*' => ['string', 'in:'.$slugs],
            'volume' => ['nullable', 'string', 'max:160'],
            'frequency' => ['nullable', 'in:'.implode(',', array_keys(self::FREQUENCIES))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [...parent::messages(), 'brands.required' => 'Please choose at least one brand.'];
    }
}
