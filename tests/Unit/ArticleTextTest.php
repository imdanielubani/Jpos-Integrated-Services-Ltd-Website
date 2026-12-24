<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Content\ArticleText;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ArticleTextTest extends TestCase
{
    #[Test]
    public function plain_text_becomes_paragraphs_headings_and_lists(): void
    {
        $blocks = ArticleText::toBlocks("First line\ncontinues here.\n\n## A heading\n- One\n- Two\nAfter the list.");

        $this->assertSame([
            ['p' => 'First line continues here.'],
            ['h2' => 'A heading'],
            ['list' => ['One', 'Two']],
            ['p' => 'After the list.'],
        ], $blocks);
    }

    #[Test]
    public function blocks_round_trip_to_the_same_text(): void
    {
        $text = "Intro.\n\n## Heading\n\n- A\n- B\n\nEnd.";

        $this->assertSame($text, ArticleText::fromBlocks(ArticleText::toBlocks($text)));
    }

    #[Test]
    public function markup_is_kept_as_text_not_turned_into_html(): void
    {
        $blocks = ArticleText::toBlocks('<script>alert(1)</script>');

        $this->assertSame([['p' => '<script>alert(1)</script>']], $blocks);
    }

    #[Test]
    public function reading_time_is_at_least_one_minute(): void
    {
        $this->assertSame(1, ArticleText::readingMinutes([['p' => 'Short.']]));
        $this->assertSame(2, ArticleText::readingMinutes([['p' => str_repeat('word ', 300)]]));
    }
}
