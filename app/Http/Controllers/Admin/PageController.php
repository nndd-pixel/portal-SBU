<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GreetingRequest;
use App\Http\Requests\Admin\VisionMissionRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    use HandlesMedia;

    /**
     * Show the form for editing the leader's greeting.
     */
    public function editGreeting(): View
    {
        $page = Page::query()->firstOrNew(
            ['key' => Page::KEY_GREETING],
            ['title' => 'Sambutan Pimpinan'],
        );

        $this->authorize('update', $page);

        return view('admin.pages.greeting', [
            'page' => $page,
        ]);
    }

    /**
     * Update the leader's greeting.
     */
    public function updateGreeting(GreetingRequest $request): RedirectResponse
    {
        $page = Page::query()->firstOrNew(
            ['key' => Page::KEY_GREETING],
            ['title' => 'Sambutan Pimpinan'],
        );

        $this->authorize('update', $page);

        $validated = $request->validated();

        $attributes = [
            'title' => $page->title ?: 'Sambutan Pimpinan',
            'content' => $validated['content'],
            'leader_name' => $validated['leader_name'],
            'leader_position' => $validated['leader_position'],
        ];

        if ($request->hasFile('image')) {
            $this->deleteMedia($page->image);
            $attributes['image'] = $this->storeMedia($request->file('image'), 'pages');
        }

        $page->fill($attributes)->save();

        return redirect()
            ->route('admin.pages.greeting.edit')
            ->with('status', 'Sambutan pimpinan berhasil diperbarui.');
    }

    /**
     * Show the form for editing the vision and mission page.
     */
    public function editVisionMission(): View
    {
        $page = Page::query()->firstOrNew(
            ['key' => Page::KEY_VISION_MISSION],
            ['title' => 'Visi dan Misi'],
        );

        $this->authorize('update', $page);

        return view('admin.pages.vision-mission', [
            'page' => $page,
        ]);
    }

    /**
     * Update the vision and mission page.
     */
    public function updateVisionMission(VisionMissionRequest $request): RedirectResponse
    {
        $page = Page::query()->firstOrNew(
            ['key' => Page::KEY_VISION_MISSION],
            ['title' => 'Visi dan Misi'],
        );

        $this->authorize('update', $page);

        $validated = $request->validated();

        $page->fill([
            'title' => $validated['title'],
            'content' => $validated['content'],
        ])->save();

        return redirect()
            ->route('admin.pages.vision-mission.edit')
            ->with('status', 'Halaman visi dan misi berhasil diperbarui.');
    }
}
