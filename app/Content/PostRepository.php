<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\Post;

final class PostRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'posts';
    }

    /** Published insights whose date has arrived, newest first. */
    protected function fetch(): array
    {
        return Post::live()
            ->orderByDesc('published_at')->orderByDesc('id')
            ->get()
            ->map(fn (Post $post): array => $post->toContent())
            ->all();
    }
}
