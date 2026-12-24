<?php

declare(strict_types=1);

namespace App\Content;

final class TestimonialRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'testimonials';
    }
}
