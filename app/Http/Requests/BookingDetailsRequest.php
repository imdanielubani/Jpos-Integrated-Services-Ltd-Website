<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class BookingDetailsRequest extends PublicFormRequest
{
    public const PURPOSES = [
        'leisure' => 'Leisure',
        'business' => 'Business',
        'relocation' => 'Relocation or long stay',
        'other' => 'Other',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function fields(): array
    {
        return [
            'checkin' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'checkout' => ['required', 'date_format:Y-m-d', 'after:checkin'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.config('jpos.apartments.max_guests')],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s]{7,30}$/'],
            'arrival_time' => ['nullable', 'date_format:H:i'],
            'purpose' => ['nullable', 'in:'.implode(',', array_keys(self::PURPOSES))],
            'requests' => ['nullable', 'string', 'max:1500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'full name', 'phone' => 'phone number', 'checkin' => 'arrival date', 'checkout' => 'departure date'];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'phone.regex' => 'Please enter a phone number using digits, spaces and an optional +.',
            'checkin.after_or_equal' => 'Arrival cannot be in the past.',
            'checkout.after' => 'Departure must be after arrival.',
        ];
    }
}
