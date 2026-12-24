<x-admin.layout title="Insights" section="content" heading="Website content" subheading="Guides and articles on the Insights page.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <x-admin.page-head title="Insights">
        <x-slot:actions>
            <form method="GET">
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="input w-auto" onchange="this.form.requestSubmit()">
                    <option value="">Every status</option>
                    @foreach (\App\Models\Post::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                    <option value="deleted" @selected($status === 'deleted')>Deleted</option>
                </select>
            </form>
            <a href="{{ route('admin.posts.create') }}" class="btn-primary"><x-ui.icon name="plus" :size="16" /> Write article</a>
        </x-slot:actions>
    </x-admin.page-head>

    @if ($posts->isEmpty())
        <x-admin.empty title="No articles here">{{ $status ? 'Nothing has this status.' : 'Write the first article to start the Insights page.' }}</x-admin.empty>
    @else
        <div class="card overflow-x-auto p-3 sm:p-3">
            <table class="data-table min-w-[40rem]">
                <thead><tr><th scope="col">Title</th><th scope="col">Category</th><th scope="col">Status</th><th scope="col">Date</th><th></th></tr></thead>
                <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td class="font-medium">{{ $post->title }}</td>
                            <td>{{ $post->category }}</td>
                            <td>
                                @if ($post->trashed())
                                    <span class="chip bg-danger/10 text-danger">Deleted</span>
                                @elseif ($post->status === 'published' && $post->published_at?->isFuture())
                                    <span class="chip bg-info/12 text-info">Scheduled</span>
                                @else
                                    <x-admin.status :status="$post->status" :label="\App\Models\Post::STATUSES[$post->status]" />
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-ink/70">{{ $post->published_at?->format('j M Y') }}</td>
                            <td class="text-right">
                                @if ($post->trashed())
                                    <form method="POST" action="{{ route('admin.posts.restore', $post->id) }}">@csrf<button type="submit" class="btn-light">Restore</button></form>
                                @else
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn-light"><x-ui.icon name="edit" :size="16" /> Edit</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-admin.pagination :paginator="$posts" />
    @endif
</x-admin.layout>
