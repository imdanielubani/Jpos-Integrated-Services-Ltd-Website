<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\Faq;

final class FaqRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'faqs';
    }

    protected function fetch(): array
    {
        return Faq::where('is_published', true)
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->map(fn (Faq $faq): array => $faq->toContent())
            ->all();
    }
}
