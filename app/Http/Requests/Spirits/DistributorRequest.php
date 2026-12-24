<?php

declare(strict_types=1);

namespace App\Http\Requests\Spirits;

final class DistributorRequest extends TradeFormRequest
{
    /**
     * @return array<string, mixed>
     */
    protected function fields(): array
    {
        return [
            ...$this->contactFields(),
            'registration' => ['nullable', 'string', 'max:40'],
            'years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'regions' => ['required', 'string', 'max:300'],
            'current_brands' => ['nullable', 'string', 'max:500'],
            'storage' => ['nullable', 'in:yes,no'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [...parent::attributes(), 'regions' => 'regions you cover'];
    }
}
