<?php

declare(strict_types=1);

namespace App\Content;

final class FaqRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'faqs';
    }
}
