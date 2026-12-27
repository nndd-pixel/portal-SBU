@php
    $isEdit = $slide->exists;
    $inputClass = 'h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-lg text-ink';
@endphp

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="title" class="{{ $labelClass }}">Judul Slide</label>
        <input id="title" name="title" type="text" value="{{ old('title', $slide->title) }}" required maxlength="255" class="{{ $inputClass }}" />
    </div>

    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="subtitle" class="{{ $labelClass }}">Subjudul <span class="font-body text-body-sm text-text-muted">(opsional)</span></label>
        <textarea id="subtitle" name="subtitle" rows="3" class="w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm leading-relaxed text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">{{ old('subtitle', $slide->subtitle) }}</textarea>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="image" class="{{ $labelClass }}">Gambar <span class="font-body text-body-sm text-text-muted">(jpg, png, webp; maks. 2 MB)</span></label>
        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            @if (! $isEdit) required @endif
            class="block w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm text-ink file:mr-3 file:rounded-sm file:border-0 file:bg-sand file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-ink focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        />
        @if ($isEdit && $slide->image)
            <span class="break-all font-body text-body-sm text-text-muted">Gambar saat ini: {{ $slide->image }}</span>
        @endif
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="link" class="{{ $labelClass }}">Tautan <span class="font-body text-body-sm text-text-muted">(opsional, contoh: /galeri)</span></label>
        <input id="link" name="link" type="text" value="{{ old('link', $slide->link) }}" maxlength="255" placeholder="/galeri" class="{{ $inputClass }}" />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="sort_order" class="{{ $labelClass }}">Urutan Tampil</label>
        <input id="sort_order" name="sort_order" type="number" min="0" max="999999" value="{{ old('sort_order', $slide->sort_order ?? 0) }}" required class="{{ $inputClass }}" />
    </div>

    <div class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Status</span>
        <input type="hidden" name="is_active" value="0" />
        <label for="is_active" class="flex min-h-[44px] cursor-pointer items-center gap-2.5 rounded-sm border border-border bg-bg px-3 font-body text-body-sm text-text">
            <input
                id="is_active"
                name="is_active"
                type="checkbox"
                value="1"
                @checked((bool) old('is_active', $isEdit ? $slide->is_active : true))
                class="h-4 w-4 rounded-sm border-border text-accent focus:ring-accent"
            />
            Tampilkan slide di beranda
        </label>
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button
        type="submit"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
    >
        Simpan Slide
    </button>
    <a
        href="{{ route('admin.hero-slides.index') }}"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
    >
        Batal
    </a>
</div>
