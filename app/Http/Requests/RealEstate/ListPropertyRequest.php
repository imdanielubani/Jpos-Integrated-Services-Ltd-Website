<?php

declare(strict_types=1);

namespace App\Http\Requests\RealEstate;

use App\Content\PropertyRepository;
use App\Http\Requests\PublicFormRequest;

final class ListPropertyRequest extends PublicFormRequest
{
    public const RELATIONSHIPS = [
        'owner' => 'I own the property',
        'family' => 'I represent the owner or family',
        'developer' => 'I am the developer',
        'agent' => 'I am an agent',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function fields(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'regex:/^[0-9+()\s]{7,30}$/'],
            'relationship' => ['required', 'in:'.implode(',', array_keys(self::RELATIONSHIPS))],
            'type' => ['required', 'in:'.implode(',', array_keys(PropertyRepository::TYPES))],
            'city' => ['required', 'string', 'max:120'],
            'area' => ['required', 'string', 'max:160'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'price' => ['nullable', 'string', 'max:80'],
            'title_document' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'full name', 'phone' => 'phone number', 'type' => 'listing type',
            'area' => 'area or neighbourhood', 'description' => 'property description',
            'relationship' => 'relationship to the property',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'phone.regex' => 'Please enter a phone number using digits, spaces and an optional +.',
            'description.min' => 'Please describe the property in a little more detail.',
        ];
    }
}
