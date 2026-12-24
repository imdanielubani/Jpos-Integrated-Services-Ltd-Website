<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base for public website forms: open to everyone, trims input, rejects
 * submissions that fill the hidden honeypot field and requires consent.
 */
abstract class PublicFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    abstract protected function fields(): array;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->fields(),
            'website' => ['prohibited'],
            'consent' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website.prohibited' => 'Your request could not be accepted. Please contact us by phone or WhatsApp.',
            'consent.accepted' => 'Please confirm that we may use your details to respond.',
            'required' => 'Please enter your :attribute.',
            'email' => 'Please enter a valid email address.',
        ];
    }

    /**
     * Validated values without the honeypot and consent flags.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return collect($this->validated())->except(['website', 'consent'])->all();
    }
}
