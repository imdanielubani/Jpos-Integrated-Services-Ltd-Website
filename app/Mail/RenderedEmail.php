<?php

declare(strict_types=1);

namespace App\Mail;

use App\Content\ArticleText;
use App\Models\EmailTemplate;
use Illuminate\Support\HtmlString;

/**
 * An email template with its placeholders filled in. Values are escaped
 * before they are placed, so nothing a visitor types can add markup.
 */
final class RenderedEmail
{
    /** @param array<string, string> $values */
    private function __construct(public readonly EmailTemplate $template, private readonly array $values) {}

    /** @param array<string, scalar|null> $values */
    public static function make(EmailTemplate $template, array $values): self
    {
        $company = [
            'company' => (string) config('jpos.name'),
            'company_email' => (string) config('jpos.contact.email'),
            'company_phone' => (string) config('jpos.contact.phone_primary'),
        ];

        return new self($template, array_map(fn ($v): string => trim((string) $v), [...$company, ...$values]));
    }

    /** Sample values so a template can be previewed without a real enquiry. */
    public static function sample(EmailTemplate $template): self
    {
        $samples = [
            'reference' => 'JL-7K2M9Q', 'name' => 'Sample Name', 'email' => 'sample@example.com', 'phone' => '+234 800 000 0000',
            'business' => 'Sample Business Ltd', 'subject' => 'Sample subject', 'message' => 'This is where the visitor message appears.',
            'link' => url('/'), 'apartment' => 'Sample apartment', 'dates' => '12 Jan to 15 Jan', 'guests' => '2 guests',
            'note' => 'A note from the team appears here.', 'quote_link' => url('/'), 'inviter' => 'A Super Admin',
            'reply_subject' => 'Re: Sample subject (JL-7K2M9Q)', 'reply' => "Thank you for your message.\n\nThis is where the team's reply appears.",
            'role' => 'Content Editor', 'expires' => (string) config('auth.passwords.users.expire'),
        ];

        return self::make($template, array_intersect_key($samples, array_flip($template->variables ?? [])));
    }

    /** @return array<string, string> */
    public function values(): array
    {
        return $this->values;
    }

    public function subject(): string
    {
        // Subjects are plain text headers, not HTML.
        return str_replace(["\r", "\n"], ' ', $this->fill($this->template->subject, false));
    }

    public function heading(): string
    {
        return $this->fill($this->template->heading, false);
    }

    public function intro(): string
    {
        return $this->fill((string) $this->template->intro, false);
    }

    public function footer(): string
    {
        return $this->fill((string) $this->template->footer, false);
    }

    public function buttonUrl(): ?string
    {
        $url = $this->fill((string) $this->template->button_url, false);

        return $this->template->button_label && preg_match('#^https?://#', $url) ? $url : null;
    }

    /** @return list<array{type: string, html: HtmlString|list<HtmlString>}> */
    public function blocks(): array
    {
        // Fill before splitting so a multi line message keeps its paragraphs.
        return collect(ArticleText::toBlocks($this->fill($this->template->body, false)))
            ->reject(fn (array $b): bool => isset($b['p']) && trim($b['p']) === '')
            ->map(fn (array $b): array => isset($b['list'])
                ? ['type' => 'list', 'html' => array_map($this->inline(...), $b['list'])]
                : ['type' => isset($b['h2']) ? 'h2' : 'p', 'html' => $this->inline($b['h2'] ?? $b['p'])])
            ->values()->all();
    }

    /** Plain text version for mail clients that do not show HTML. */
    public function text(): string
    {
        $body = str_replace('**', '', $this->fill($this->template->body, false));
        $button = $this->buttonUrl() ? "\n\n{$this->template->button_label}: {$this->buttonUrl()}" : '';

        return trim(implode("\n\n", array_filter([$this->heading(), $this->intro(), $body]))).$button."\n\n".$this->footer();
    }

    private function inline(string $text): HtmlString
    {
        return new HtmlString(preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', e($text)) ?? e($text));
    }

    private function fill(string $text, bool $escape): string
    {
        $pairs = [];
        foreach ($this->values as $key => $value) {
            $pairs['{'.$key.'}'] = $escape ? e($value) : $value;
        }

        // Unknown placeholders are removed rather than shown to the reader.
        return (string) preg_replace('/\{[a-z_]+\}/', '', strtr($text, $pairs));
    }
}
