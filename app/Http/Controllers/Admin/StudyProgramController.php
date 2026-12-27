<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use HandlesMedia;

    /**
     * Display a listing of study programs.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        $search = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('name', "%{$search}%", caseSensitive: false)
                        ->orWhereLike('degree', "%{$search}%", caseSensitive: false);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new study program.
     */
    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.study-programs.create', [
            'program' => new StudyProgram([
                'degree' => 'Sarjana (S1)',
                'accreditation' => 'Akreditasi Baik Sekali',
            ]),
        ]);
    }

    /**
     * Store a newly created study program.
     */
    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $this->authorize('create', StudyProgram::class);

        $validated = $request->validated();

        $attributes = [
            'name' => $validated['name'],
            'slug' => $this->resolveSlug($validated['name'], $validated['slug'] ?? null),
            'degree' => $validated['degree'],
            'accreditation' => $validated['accreditation'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('image')) {
            $attributes['image'] = $this->storeMedia($request->file('image'), 'study-programs');
        }

        $program = StudyProgram::query()->create($attributes);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', "Program studi \"{$program->name}\" berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified study program.
     */
    public function edit(StudyProgram $studyProgram): View
    {
        $this->authorize('update', $studyProgram);

        return view('admin.study-programs.edit', [
            'program' => $studyProgram,
        ]);
    }

    /**
     * Update the specified study program.
     */
    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('update', $studyProgram);

        $validated = $request->validated();

        $attributes = [
            'name' => $validated['name'],
            'slug' => $this->resolveSlug($validated['name'], $validated['slug'] ?? null, $studyProgram->id),
            'degree' => $validated['degree'],
            'accreditation' => $validated['accreditation'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('image')) {
            $this->deleteMedia($studyProgram->image);
            $attributes['image'] = $this->storeMedia($request->file('image'), 'study-programs');
        }

        $studyProgram->update($attributes);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', "Program studi \"{$studyProgram->name}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified study program.
     */
    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('delete', $studyProgram);

        $this->deleteMedia($studyProgram->image);
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * Ensure the study program slug is unique.
     */
    private function resolveSlug(string $name, ?string $requestedSlug, ?int $ignoreId = null): string
    {
        $base = Str::slug($requestedSlug ?: $name) ?: 'prodi-'.Str::lower(Str::random(6));
        $slug = $base;
        $suffix = 2;

        while (StudyProgram::query()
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
