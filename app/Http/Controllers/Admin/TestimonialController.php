<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use HandlesMedia;

    /**
     * Display a listing of testimonials.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Testimonial::class);

        $search = trim((string) $request->query('q', ''));

        $testimonials = Testimonial::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('name', "%{$search}%", caseSensitive: false)
                        ->orWhereLike('status', "%{$search}%", caseSensitive: false);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new testimonial.
     */
    public function create(): View
    {
        $this->authorize('create', Testimonial::class);

        return view('admin.testimonials.create', [
            'testimonial' => new Testimonial,
        ]);
    }

    /**
     * Store a newly created testimonial.
     */
    public function store(TestimonialRequest $request): RedirectResponse
    {
        $this->authorize('create', Testimonial::class);

        $validated = $request->validated();

        $attributes = [
            'name' => $validated['name'],
            'status' => $validated['status'],
            'content' => $validated['content'],
        ];

        if ($request->hasFile('photo')) {
            $attributes['photo'] = $this->storeMedia($request->file('photo'), 'testimonials');
        }

        $testimonial = Testimonial::query()->create($attributes);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('status', "Testimoni \"{$testimonial->name}\" berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified testimonial.
     */
    public function edit(Testimonial $testimonial): View
    {
        $this->authorize('update', $testimonial);

        return view('admin.testimonials.edit', [
            'testimonial' => $testimonial,
        ]);
    }

    /**
     * Update the specified testimonial.
     */
    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('update', $testimonial);

        $validated = $request->validated();

        $attributes = [
            'name' => $validated['name'],
            'status' => $validated['status'],
            'content' => $validated['content'],
        ];

        if ($request->hasFile('photo')) {
            $this->deleteMedia($testimonial->photo);
            $attributes['photo'] = $this->storeMedia($request->file('photo'), 'testimonials');
        }

        $testimonial->update($attributes);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('status', "Testimoni \"{$testimonial->name}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified testimonial.
     */
    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('delete', $testimonial);

        $this->deleteMedia($testimonial->photo);
        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('status', 'Testimoni berhasil dihapus.');
    }
}
