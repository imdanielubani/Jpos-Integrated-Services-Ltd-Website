<?php

declare(strict_types=1);

namespace App\Content;

use Illuminate\Support\HtmlString;

/**
 * Turns legal text into safe HTML. Everything typed is escaped first; only
 * **bold**, the known placeholders and the email link are added back.
 */
final class LegalText
{
    /** @return array<string, string> placeholder => what it stands for, for editors */
    public static function placeholders(): array
    {
        return [
            '{company}' => 'Registered company name',
            '{email}' => 'Main email address, as a link',
            '{phone}' => 'Main phone number',
            '{city}' => 'City of the head office',
            '{minimum_age}' => 'Minimum age for the spirits pages',
            '{age_cookie_days}' => 'Days the age check is remembered',
            '{partner}' => 'Spirits distribution partner',
        ];
    }

    /** @return list<array{type: string, html: HtmlString|list<HtmlString>}> */
    public static function blocks(string $text): array
    {
        return collect(ArticleText::toBlocks($text))->map(fn (array $block): array => isset($block['list'])
            ? ['type' => 'list', 'html' => array_map(self::inline(...), $block['list'])]
            : ['type' => isset($block['h2']) ? 'h3' : 'p', 'html' => self::inline($block['h2'] ?? $block['p'])]
        )->all();
    }

    public static function inline(string $text): HtmlString
    {
        $html = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', e($text)) ?? e($text);
        $email = e((string) config('jpos.contact.email'));

        return new HtmlString(strtr($html, [
            '{company}' => e((string) config('jpos.name')),
            '{email}' => $email !== '' ? "<a href=\"mailto:{$email}\">{$email}</a>" : '',
            '{phone}' => e((string) config('jpos.contact.phone_primary')),
            '{city}' => e((string) config('jpos.contact.city')),
            '{minimum_age}' => e((string) config('jpos.spirits.minimum_age')),
            '{age_cookie_days}' => e((string) config('jpos.spirits.age_cookie_days')),
            '{partner}' => e((string) config('jpos.spirits.partner')),
        ]));
    }
}
