<?php

declare(strict_types=1);

namespace App\Content;

/**
 * Converts between the plain text an editor types and the article blocks
 * the website renders. Only three things are understood: paragraphs,
 * "## " headings and "- " bullet lists. Everything is stored and shown
 * as text, so no markup typed into an article ever reaches the page.
 */
final class ArticleText
{
    /** @return list<array<string, string|list<string>>> */
    public static function toBlocks(string $text): array
    {
        $blocks = [];
        $paragraph = [];
        $list = [];

        $flush = function () use (&$blocks, &$paragraph, &$list): void {
            if ($paragraph !== []) {
                $blocks[] = ['p' => implode(' ', $paragraph)];
                $paragraph = [];
            }
            if ($list !== []) {
                $blocks[] = ['list' => $list];
                $list = [];
            }
        };

        foreach (preg_split('/\R/u', $text) ?: [] as $raw) {
            $line = trim($raw);
            if ($line === '') {
                $flush();
            } elseif (preg_match('/^#{1,3}\s+(.+)$/u', $line, $m)) {
                $flush();
                $blocks[] = ['h2' => trim($m[1])];
            } elseif (preg_match('/^[-*•]\s+(.+)$/u', $line, $m)) {
                if ($paragraph !== []) {
                    $blocks[] = ['p' => implode(' ', $paragraph)];
                    $paragraph = [];
                }
                $list[] = trim($m[1]);
            } else {
                if ($list !== []) {
                    $blocks[] = ['list' => $list];
                    $list = [];
                }
                $paragraph[] = $line;
            }
        }
        $flush();

        return $blocks;
    }

    /** @param  list<array<string, mixed>>|null  $blocks */
    public static function fromBlocks(?array $blocks): string
    {
        return collect($blocks ?? [])->map(fn (array $block): string => match (true) {
            isset($block['h2']) => '## '.$block['h2'],
            isset($block['list']) => collect($block['list'])->map(fn (string $item): string => '- '.$item)->implode("\n"),
            default => (string) ($block['p'] ?? ''),
        })->implode("\n\n");
    }

    /** Minutes to read at about 220 words a minute, never less than one. */
    public static function readingMinutes(array $blocks): int
    {
        $words = str_word_count(strip_tags(self::fromBlocks($blocks)));

        return max(1, (int) ceil($words / 220));
    }
}
