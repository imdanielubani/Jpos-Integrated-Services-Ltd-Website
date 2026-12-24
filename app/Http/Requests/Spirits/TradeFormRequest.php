<?php

declare(strict_types=1);

namespace App\Http\Requests\Spirits;

use App\Http\Requests\PublicFormRequest;

/**
 * Shared contact fields for spirits trade forms.
 */
abstract class TradeFormRequest extends PublicFormRequest
{
    public const BUSINESS_TYPES = [
        'hotel' => 'Hotel',
        'restaurant' => 'Restaurant or lounge',
        'bar' => 'Bar or club',
        'retail' => 'Retailer or supermarket',
        'events' => 'Events or catering',
        'distributor' => 'Distributor or wholesaler',
        'other' => 'Other business',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function contactFields(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:160'],
            'contact_name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'regex:/^[0-9+()\s]{7,30}$/'],
            'city' => ['required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['business_name' => 'business name', 'contact_name' => 'name', 'phone' => 'phone number', 'city' => 'city or state', 'business_type' => 'type of business'];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [...parent::messages(), 'phone.regex' => 'Please enter a phone number using digits, spaces and an optional +.'];
    }
}
