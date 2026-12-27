<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtworkRequest;
use App\Models\Artwork;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArtworkController extends Controller
{
    use HandlesMedia;

    /**
     * Display a listing of artworks.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Artwork::class);

        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', '');

        if (! in_array($category, Artwork::CATEGORIES, true)) {
            $category = '';
        }

        $artworks = Artwork::query()
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%", caseSensitive: false))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.artworks.index', [
            'artworks' => $artworks,
            'search' => $search,
            'category' => $category,
        ]);
    }

    /**
     * Show the form for creating a new artwork.
     */
    public function create(): View
    {
        $this->authorize('create', Artwork::class);

        return view('admin.artworks.create', [
            'artwork' => new Artwork([
                'year' => (int) now()->year,
                'category' => Artwork::CATEGORIES[0],
                'status' => Artwork::STATUS_DRAFT,
                'is_featured' => false,
            ]),
        ]);
    }

    /**
     * Store a newly created artwork.
     */
    public function store(ArtworkRequest $request): RedirectResponse
    {
        $this->authorize('create', Artwork::class);

        $validated = $request->validated();

        $artwork = Artwork::query()->create([
            'title' => $validated['title'],
            'slug' => $this->resolveSlug($validated['title'], $validated['slug'] ?? null),
            'artist' => $validated['artist'],
            'year' => (int) $validated['year'],
            'medium' => $validated['medium'],
            'dimensions' => $validated['dimensions'] ?? null,
            'category' => $validated['category'],
            'description' => $validated['description'],
            'image' => $this->storeMedia($request->file('image'), 'artworks'),
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.artworks.index')
            ->with('status', "Karya \"{$artwork->title}\" berhasil ditambahkan.");
    }

    /**
     * Display the specified artwork.
     */
    public function show(Artwork $artwork): View
    {
        $this->authorize('view', $artwork);

        $artwork->load('exhibitions');

        return view('admin.artworks.show', [
            'artwork' => $artwork,
        ]);
    }

    /**
     * Show the form for editing the specified artwork.
     */
    public function edit(Artwork $artwork): View
    {
        $this->authorize('update', $artwork);

        return view('admin.artworks.edit', [
            'artwork' => $artwork,
        ]);
    }

    /**
     * Update the specified artwork.
     */
    public function update(ArtworkRequest $request, Artwork $artwork): RedirectResponse
    {
        $this->authorize('update', $artwork);

        $validated = $request->validated();

        $attributes = [
            'title' => $validated['title'],
            'slug' => $this->resolveSlug($validated['title'], $validated['slug'] ?? null, $artwork->id),
            'artist' => $validated['artist'],
            'year' => (int) $validated['year'],
            'medium' => $validated['medium'],
            'dimensions' => $validated['dimensions'] ?? null,
            'category' => $validated['category'],
            'description' => $validated['description'],
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'status' => $validated['status'],
        ];

        if ($request->hasFile('image')) {
            $this->deleteMedia($artwork->image);
            $attributes['image'] = $this->storeMedia($request->file('image'), 'artworks');
        }

        $artwork->update($attributes);

        return redirect()
            ->route('admin.artworks.index')
            ->with('status', "Karya \"{$artwork->title}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified artwork.
     */
    public function destroy(Artwork $artwork): RedirectResponse
    {
        $this->authorize('delete', $artwork);

        $this->deleteMedia($artwork->image);
        $artwork->delete();

        return redirect()
            ->route('admin.artworks.index')
            ->with('status', 'Karya berhasil dihapus.');
    }

    /**
     * Ensure the artwork slug is unique.
     */
    private function resolveSlug(string $title, ?string $requestedSlug, ?int $ignoreId = null): string
    {
        $base = Str::slug($requestedSlug ?: $title) ?: 'karya-'.Str::lower(Str::random(6));
        $slug = $base;
        $suffix = 2;

        while (Artwork::query()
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
