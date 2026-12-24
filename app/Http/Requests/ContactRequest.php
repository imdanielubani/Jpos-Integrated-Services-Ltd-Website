<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class ContactRequest extends PublicFormRequest
{
    public const TOPICS = [
        'apartments' => 'Serviced apartments',
        'spirits' => 'Premium spirits (trade)',
        'property' => 'Real estate',
        'projects' => 'Projects and procurement',
        'general' => 'Something else',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function fields(): array
    {
        return [
            'topic' => ['required', 'in:'.implode(',', array_keys(self::TOPICS))],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+()\s]{7,30}$/'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'full name', 'phone' => 'phone number'];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'phone.regex' => 'Please enter a phone number using digits, spaces and an optional +.',
            'message.min' => 'Please tell us a little more so we can help.',
        ];
    }
}
