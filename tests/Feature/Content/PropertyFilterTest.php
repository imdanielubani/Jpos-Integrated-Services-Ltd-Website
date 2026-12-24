<?php

declare(strict_types=1);

namespace Tests\Feature\Content;

use App\Content\PropertyFilter;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PropertyFilterTest extends TestCase
{
    #[Test]
    public function it_keeps_valid_filters(): void
    {
        $filter = PropertyFilter::fromQuery(['type' => 'land', 'location' => 'lagos', 'sort' => 'price-desc']);

        $this->assertSame('land', $filter->type);
        $this->assertSame('lagos', $filter->location);
        $this->assertSame('price-desc', $filter->sort);
        $this->assertTrue($filter->isFiltered());
    }

    #[Test]
    public function it_falls_back_to_defaults_for_invalid_values(): void
    {
        $filter = PropertyFilter::fromQuery(['type' => 'castle', 'sort' => 'random', 'bedrooms' => 'many']);

        $this->assertNull($filter->type);
        $this->assertNull($filter->bedrooms);
        $this->assertSame('latest', $filter->sort);
        $this->assertFalse($filter->isFiltered());
    }
}
