<?php

declare(strict_types=1);

namespace App\Http\Requests\Spirits;

final class TradeAccountRequest extends TradeFormRequest
{
    /**
     * @return array<string, mixed>
     */
    protected function fields(): array
    {
        return [
            ...$this->contactFields(),
            'business_type' => ['required', 'in:'.implode(',', array_keys(self::BUSINESS_TYPES))],
            'registration' => ['nullable', 'string', 'max:40'],
            'monthly_volume' => ['nullable', 'string', 'max:160'],
        ];
    }
}
