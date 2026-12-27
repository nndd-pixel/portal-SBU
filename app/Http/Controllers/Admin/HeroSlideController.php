<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use HandlesMedia;

    /**
     * Display a listing of hero slides.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', HeroSlide::class);

        $search = trim((string) $request->query('q', ''));

        $slides = HeroSlide::query()
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%", caseSensitive: false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new hero slide.
     */
    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return view('admin.hero-slides.create', [
            'slide' => new HeroSlide([
                'sort_order' => (int) HeroSlide::query()->max('sort_order') + 1,
                'is_active' => true,
            ]),
        ]);
    }

    /**
     * Store a newly created hero slide.
     */
    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $this->authorize('create', HeroSlide::class);

        $validated = $request->validated();

        $slide = HeroSlide::query()->create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'image' => $this->storeMedia($request->file('image'), 'hero-slides'),
            'link' => $validated['link'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', "Slide \"{$slide->title}\" berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified hero slide.
     */
    public function edit(HeroSlide $heroSlide): View
    {
        $this->authorize('update', $heroSlide);

        return view('admin.hero-slides.edit', [
            'slide' => $heroSlide,
        ]);
    }

    /**
     * Update the specified hero slide.
     */
    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('update', $heroSlide);

        $validated = $request->validated();

        $attributes = [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'link' => $validated['link'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];

        if ($request->hasFile('image')) {
            $this->deleteMedia($heroSlide->image);
            $attributes['image'] = $this->storeMedia($request->file('image'), 'hero-slides');
        }

        $heroSlide->update($attributes);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', "Slide \"{$heroSlide->title}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified hero slide.
     */
    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('delete', $heroSlide);

        $this->deleteMedia($heroSlide->image);
        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Slide berhasil dihapus.');
    }
}
