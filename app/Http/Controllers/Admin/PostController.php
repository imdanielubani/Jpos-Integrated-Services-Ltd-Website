<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Content\ArticleText;
use App\Http\Controllers\Controller;
use App\Media\PhotoInput;
use App\Models\Post;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Insight articles: written as plain text, scheduled and previewed before going live. */
final class PostController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        return view('admin.posts.index', [
            'posts' => Post::query()
                ->when($status === 'deleted', fn ($q) => $q->onlyTrashed())
                ->when(array_key_exists((string) $status, Post::STATUSES), fn ($q) => $q->where('status', $status))
                ->orderByDesc('published_at')->orderByDesc('id')->paginate(25)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Post(['status' => 'draft', 'published_at' => now()]));
    }

    public function store(Request $request): RedirectResponse
    {
        $post = $this->save(new Post, $request);

        return to_route('admin.posts.edit', $post)->with('success', 'Article created.');
    }

    public function edit(Post $post): View
    {
        return $this->form($post);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->save($post, $request);

        return back()->with('success', 'Article saved.');
    }

    /** Shows the saved article exactly as the website will, whatever its status. */
    public function preview(Post $post): View
    {
        $record = new Fluent($post->toContent());

        return view('pages.blog.show', [
            'seo' => new Seo(title: 'Preview: '.$post->title, description: (string) $post->excerpt, index: false),
            'post' => $record,
            'related' => collect(),
            'previewing' => true,
        ]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        Audit::record('deleted', 'insights', $post, "Deleted the article {$post->title}", old: $post->only(['title', 'status']));
        $post->delete();

        return to_route('admin.posts.index')->with('success', 'Article deleted. It can be restored from Deleted.');
    }

    public function restore(int $id): RedirectResponse
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        if (Post::where('slug', $post->slug)->exists()) {
            return back()->with('error', 'Another article now uses this web address.');
        }
        $post->restore();
        $post->update(['status' => 'draft']);
        Audit::record('restored', 'insights', $post, "Restored the article {$post->title} as a draft");

        return to_route('admin.posts.edit', $post)->with('success', 'Article restored as a draft.');
    }

    private function form(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'body' => ArticleText::fromBlocks($post->body),
            'photos' => $post->image ? PhotoInput::forForm([['src' => $post->image, 'alt' => (string) $post->image_alt]]) : [],
            'categories' => Post::withTrashed()->distinct()->orderBy('category')->pluck('category')->filter()->all(),
        ]);
    }

    private function save(Post $post, Request $request): Post
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'alpha_dash', 'max:160', Rule::unique(Post::class)->ignore($post)->withoutTrashed()],
            'excerpt' => ['required', 'string', 'max:300'],
            'category' => ['required', 'string', 'max:60'],
            'status' => ['required', Rule::in(array_keys(Post::STATUSES))],
            'published_at' => ['required', 'date_format:Y-m-d'],
            'body' => ['required', 'string', 'max:40000'],
            ...PhotoInput::rules('photos', 1),
        ]);

        $blocks = ArticleText::toBlocks($data['body']);
        $photo = $data['photos'][0] ?? null;
        $creating = ! $post->exists;
        $post->fill([
            ...collect($data)->except(['photos', 'body'])->all(),
            'body' => $blocks,
            'reading_minutes' => ArticleText::readingMinutes($blocks),
            'image' => $photo['src'] ?? null,
            'image_alt' => $photo['alt'] ?? null,
        ]);
        Audit::save('insights', $post, ($creating ? 'Created' : 'Updated')." the article {$post->title}");

        return $post;
    }
}
