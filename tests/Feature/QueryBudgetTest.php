<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Public pages read their content from the cache, so the database is barely touched. */
final class QueryBudgetTest extends TestCase
{
    private const BUDGET = 20;

    /** @return array<string, array{string}> */
    public static function pages(): array
    {
        return array_map(fn (string $p): array => [$p], [
            'home' => '/', 'apartments' => '/apartments', 'listings' => '/real-estate/listings',
            'insights' => '/insights', 'faq' => '/faq', 'about' => '/about', 'contact' => '/contact',
        ]);
    }

    #[Test]
    #[DataProvider('pages')]
    public function a_public_page_stays_within_its_query_budget(string $path): void
    {
        $this->get($path)->assertOk();   // first visit fills the cache

        DB::enableQueryLog();
        $this->app->forgetInstance('cache.memo');
        $this->get($path)->assertOk();

        $this->assertLessThanOrEqual(self::BUDGET, count(DB::getQueryLog()), "{$path} ran too many queries.");
    }
}
