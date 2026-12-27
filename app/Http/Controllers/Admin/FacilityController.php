<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesMedia;

    /**
     * Display a listing of facilities.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Facility::class);

        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%", caseSensitive: false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new facility.
     */
    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return view('admin.facilities.create', [
            'facility' => new Facility,
        ]);
    }

    /**
     * Store a newly created facility.
     */
    public function store(FacilityRequest $request): RedirectResponse
    {
        $this->authorize('create', Facility::class);

        $validated = $request->validated();

        $facility = Facility::query()->create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'image' => $this->storeMedia($request->file('image'), 'facilities'),
        ]);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', "Fasilitas \"{$facility->name}\" berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified facility.
     */
    public function edit(Facility $facility): View
    {
        $this->authorize('update', $facility);

        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    /**
     * Update the specified facility.
     */
    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $this->authorize('update', $facility);

        $validated = $request->validated();

        $attributes = [
            'name' => $validated['name'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('image')) {
            $this->deleteMedia($facility->image);
            $attributes['image'] = $this->storeMedia($request->file('image'), 'facilities');
        }

        $facility->update($attributes);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', "Fasilitas \"{$facility->name}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified facility.
     */
    public function destroy(Facility $facility): RedirectResponse
    {
        $this->authorize('delete', $facility);

        $this->deleteMedia($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
