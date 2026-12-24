<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\Testimonial;

final class TestimonialRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'testimonials';
    }

    /** Only reviews published with the person's confirmed permission. */
    protected function fetch(): array
    {
        return Testimonial::where('is_published', true)
            ->where('consent_confirmed', true)
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->map(fn (Testimonial $testimonial): array => $testimonial->toContent())
            ->all();
    }
}
