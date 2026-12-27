<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesMedia;

    /**
     * Display a listing of posts.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $type = (string) $request->query('type', '');

        if (! in_array($type, [Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT], true)) {
            $type = '';
        }

        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->with('user')
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('title', "%{$search}%", caseSensitive: false)
                        ->orWhereLike('content', "%{$search}%", caseSensitive: false);
                });
            })
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'type' => $type,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new post.
     */
    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.create', [
            'post' => new Post([
                'type' => Post::TYPE_NEWS,
                'status' => Post::STATUS_DRAFT,
                'published_at' => now(),
            ]),
        ]);
    }

    /**
     * Store a newly created post.
     */
    public function store(PostRequest $request): RedirectResponse
    {
        $this->authorize('create', Post::class);

        $validated = $request->validated();

        $attributes = [
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $this->resolveSlug($validated['title'], $validated['slug'] ?? null),
            'content' => $validated['content'],
            'type' => $validated['type'],
            'status' => $validated['status'],
            'published_at' => $validated['published_at'] ?? null,
            'expired_at' => $validated['expired_at'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $attributes['image'] = $this->storeMedia($request->file('image'), 'posts');
        }

        $post = Post::query()->create($attributes);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', "Konten \"{$post->title}\" berhasil disimpan.");
    }

    /**
     * Show the form for editing the specified post.
     */
    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('admin.posts.edit', [
            'post' => $post,
        ]);
    }

    /**
     * Update the specified post.
     */
    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $validated = $request->validated();

        $attributes = [
            'title' => $validated['title'],
            'slug' => $this->resolveSlug($validated['title'], $validated['slug'] ?? null, $post->id),
            'content' => $validated['content'],
            'type' => $validated['type'],
            'status' => $validated['status'],
            'published_at' => $validated['published_at'] ?? null,
            'expired_at' => $validated['expired_at'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $this->deleteMedia($post->image);
            $attributes['image'] = $this->storeMedia($request->file('image'), 'posts');
        }

        $post->update($attributes);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', "Konten \"{$post->title}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified post.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $this->deleteMedia($post->image);
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Konten berhasil dihapus.');
    }

    /**
     * Ensure the post slug is unique.
     */
    private function resolveSlug(string $title, ?string $requestedSlug, ?int $ignoreId = null): string
    {
        $base = Str::slug($requestedSlug ?: $title) ?: 'konten-'.Str::lower(Str::random(6));
        $slug = $base;
        $suffix = 2;

        while (Post::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
