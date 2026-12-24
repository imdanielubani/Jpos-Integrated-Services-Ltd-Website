<?php

declare(strict_types=1);

namespace App\Content;

final class PostRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'posts';
    }
}
