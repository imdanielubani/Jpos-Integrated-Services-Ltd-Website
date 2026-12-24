<?php

declare(strict_types=1);

namespace App\Http\Requests\RealEstate;

use App\Http\Requests\PublicFormRequest;

final class PropertyEnquiryRequest extends PublicFormRequest
{
    public const INTERESTS = [
        'viewing' => 'Arrange a viewing',
        'details' => 'More details and documents',
        'offer' => 'Discuss an offer',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function fields(): array
    {
        return [
            'interest' => ['required', 'in:'.implode(',', array_keys(self::INTERESTS))],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'regex:/^[0-9+()\s]{7,30}$/'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'full name', 'phone' => 'phone number', 'interest' => 'reason for enquiring'];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [...parent::messages(), 'phone.regex' => 'Please enter a phone number using digits, spaces and an optional +.'];
    }
}
