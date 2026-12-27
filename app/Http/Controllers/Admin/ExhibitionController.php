<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExhibitionRequest;
use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExhibitionController extends Controller
{
    use HandlesMedia;

    /**
     * Display a listing of exhibitions.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Exhibition::class);

        $search = trim((string) $request->query('q', ''));

        $exhibitions = Exhibition::query()
            ->withCount('artworks')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('title', "%{$search}%", caseSensitive: false)
                        ->orWhereLike('location', "%{$search}%", caseSensitive: false);
                });
            })
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.exhibitions.index', [
            'exhibitions' => $exhibitions,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new exhibition.
     */
    public function create(): View
    {
        $this->authorize('create', Exhibition::class);

        return view('admin.exhibitions.create', [
            'exhibition' => new Exhibition([
                'start_date' => now()->toDateString(),
                'end_date' => now()->addWeek()->toDateString(),
                'status' => Exhibition::STATUS_DRAFT,
            ]),
            'artworks' => Artwork::query()->orderBy('title')->get(),
        ]);
    }

    /**
     * Store a newly created exhibition.
     */
    public function store(ExhibitionRequest $request): RedirectResponse
    {
        $this->authorize('create', Exhibition::class);

        $validated = $request->validated();

        $exhibition = Exhibition::query()->create([
            'title' => $validated['title'],
            'slug' => $this->resolveSlug($validated['title'], $validated['slug'] ?? null),
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'location' => $validated['location'],
            'poster' => $this->storeMedia($request->file('poster'), 'exhibitions'),
            'status' => $validated['status'],
        ]);

        $this->syncArtworks($request, $exhibition);

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('status', "Pameran \"{$exhibition->title}\" berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified exhibition.
     */
    public function edit(Exhibition $exhibition): View
    {
        $this->authorize('update', $exhibition);

        $exhibition->load('artworks');

        return view('admin.exhibitions.edit', [
            'exhibition' => $exhibition,
            'artworks' => Artwork::query()->orderBy('title')->get(),
        ]);
    }

    /**
     * Update the specified exhibition.
     */
    public function update(ExhibitionRequest $request, Exhibition $exhibition): RedirectResponse
    {
        $this->authorize('update', $exhibition);

        $validated = $request->validated();

        $attributes = [
            'title' => $validated['title'],
            'slug' => $this->resolveSlug($validated['title'], $validated['slug'] ?? null, $exhibition->id),
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'location' => $validated['location'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('poster')) {
            $this->deleteMedia($exhibition->poster);
            $attributes['poster'] = $this->storeMedia($request->file('poster'), 'exhibitions');
        }

        $exhibition->update($attributes);

        $this->syncArtworks($request, $exhibition);

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('status', "Pameran \"{$exhibition->title}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified exhibition.
     */
    public function destroy(Exhibition $exhibition): RedirectResponse
    {
        $this->authorize('delete', $exhibition);

        $this->deleteMedia($exhibition->poster);
        $exhibition->artworks()->detach();
        $exhibition->delete();

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('status', 'Pameran berhasil dihapus.');
    }

    /**
     * Sync selected artworks with the exhibition when provided.
     */
    private function syncArtworks(Request $request, Exhibition $exhibition): void
    {
        $hasArtworkInput = $request->has('artworks')
            || $request->has('artwork_ids')
            || $request->boolean('artworks_clear');

        if (! $hasArtworkInput) {
            return;
        }

        $rawIds = $request->input('artworks', $request->input('artwork_ids', []));
        $ids = collect(is_array($rawIds) ? $rawIds : [])
            ->filter(fn ($id): bool => $id !== null && $id !== '')
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();

        $exhibition->artworks()->sync($ids);
    }

    /**
     * Ensure the exhibition slug is unique.
     */
    private function resolveSlug(string $title, ?string $requestedSlug, ?int $ignoreId = null): string
    {
        $base = Str::slug($requestedSlug ?: $title) ?: 'pameran-'.Str::lower(Str::random(6));
        $slug = $base;
        $suffix = 2;

        while (Exhibition::query()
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
