<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    /**
     * Display a listing of site links.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SiteLink::class);

        $search = trim((string) $request->query('q', ''));

        $links = SiteLink::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('label', "%{$search}%", caseSensitive: false)
                        ->orWhereLike('url', "%{$search}%", caseSensitive: false);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new site link.
     */
    public function create(): View
    {
        $this->authorize('create', SiteLink::class);

        return view('admin.site-links.create', [
            'link' => new SiteLink([
                'sort_order' => (int) SiteLink::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    /**
     * Store a newly created site link.
     */
    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $this->authorize('create', SiteLink::class);

        $validated = $request->validated();

        $link = SiteLink::query()->create([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'sort_order' => (int) $validated['sort_order'],
        ]);

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', "Tautan \"{$link->label}\" berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified site link.
     */
    public function edit(SiteLink $siteLink): View
    {
        $this->authorize('update', $siteLink);

        return view('admin.site-links.edit', [
            'link' => $siteLink,
        ]);
    }

    /**
     * Update the specified site link.
     */
    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('update', $siteLink);

        $validated = $request->validated();

        $siteLink->update([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'sort_order' => (int) $validated['sort_order'],
        ]);

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', "Tautan \"{$siteLink->label}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified site link.
     */
    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('delete', $siteLink);

        $siteLink->delete();

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil dihapus.');
    }
}
