@php
    $inputClass = 'h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-lg text-ink';
@endphp

<div class="grid grid-cols-1 gap-5">
    <div class="flex flex-col gap-1.5">
        <label for="label" class="{{ $labelClass }}">Label</label>
        <input
            id="label"
            name="label"
            type="text"
            value="{{ old('label', $link->label) }}"
            required
            maxlength="255"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="url" class="{{ $labelClass }}">URL</label>
        <input
            id="url"
            name="url"
            type="url"
            value="{{ old('url', $link->url) }}"
            required
            maxlength="255"
            placeholder="https://contoh.ac.id"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="sort_order" class="{{ $labelClass }}">Urutan Tampil</label>
        <input
            id="sort_order"
            name="sort_order"
            type="number"
            value="{{ old('sort_order', $link->sort_order ?? 0) }}"
            required
            min="0"
            max="999999"
            class="{{ $inputClass }}"
        />
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button
        type="submit"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
    >
        Simpan Tautan
    </button>
    <a
        href="{{ route('admin.site-links.index') }}"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
    >
        Batal
    </a>
</div>
