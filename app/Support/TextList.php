<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Converts between the plain text boxes in the dashboard and the lists the
 * website stores: one item per line, or paragraphs split by a blank line.
 */
final class TextList
{
    /** @return list<string> */
    public static function lines(?string $text): array
    {
        return collect(preg_split('/\R/u', (string) $text))
            ->map(fn (string $line): string => trim($line))
            ->filter()->values()->all();
    }

    /** @return list<string> */
    public static function paragraphs(?string $text): array
    {
        return collect(preg_split('/\R\s*\R/u', trim((string) $text)))
            ->map(fn (string $paragraph): string => trim((string) preg_replace('/\s*\R\s*/u', ' ', $paragraph)))
            ->filter()->values()->all();
    }

    /** @param list<string>|null $items */
    public static function toLines(?array $items): string
    {
        return implode("\n", $items ?? []);
    }

    /** @param list<string>|null $items */
    public static function toParagraphs(?array $items): string
    {
        return implode("\n\n", $items ?? []);
    }
}
