@php
    $categoryOptions = array_combine(\App\Models\Artwork::CATEGORIES, \App\Models\Artwork::CATEGORIES);
    $statusOptions = [
        \App\Models\Artwork::STATUS_DRAFT => 'Draf',
        \App\Models\Artwork::STATUS_PUBLISHED => 'Terbit',
    ];

    $isEdit = $artwork->exists;
    $inputClass = 'h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-lg text-ink';
@endphp

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="title" class="{{ $labelClass }}">Judul Karya</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $artwork->title) }}"
            required
            maxlength="255"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="slug" class="{{ $labelClass }}">Slug <span class="font-body text-body-sm text-text-muted">(opsional)</span></label>
        <input
            id="slug"
            name="slug"
            type="text"
            value="{{ old('slug', $artwork->slug) }}"
            maxlength="255"
            placeholder="Dibuat otomatis dari judul"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="artist" class="{{ $labelClass }}">Perupa / Seniman</label>
        <input
            id="artist"
            name="artist"
            type="text"
            value="{{ old('artist', $artwork->artist) }}"
            required
            maxlength="255"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="year" class="{{ $labelClass }}">Tahun</label>
        <input
            id="year"
            name="year"
            type="number"
            value="{{ old('year', $artwork->year) }}"
            required
            min="1900"
            max="{{ now()->year + 1 }}"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="category" class="{{ $labelClass }}">Kategori</label>
        <select id="category" name="category" required class="{{ $inputClass }}">
            @foreach ($categoryOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $artwork->category) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="medium" class="{{ $labelClass }}">Medium / Teknik</label>
        <input
            id="medium"
            name="medium"
            type="text"
            value="{{ old('medium', $artwork->medium) }}"
            required
            maxlength="255"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="dimensions" class="{{ $labelClass }}">Dimensi <span class="font-body text-body-sm text-text-muted">(opsional)</span></label>
        <input
            id="dimensions"
            name="dimensions"
            type="text"
            value="{{ old('dimensions', $artwork->dimensions) }}"
            maxlength="255"
            class="{{ $inputClass }}"
        />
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
        @if ($isEdit && $artwork->image)
            <span class="break-all font-body text-body-sm text-text-muted">Gambar saat ini: {{ $artwork->image }}</span>
        @endif
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="status" class="{{ $labelClass }}">Status Publikasi</label>
        <select id="status" name="status" required class="{{ $inputClass }}">
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $artwork->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Karya Pilihan</span>
        <input type="hidden" name="is_featured" value="0" />
        <label for="is_featured" class="flex min-h-[44px] cursor-pointer items-center gap-2.5 rounded-sm border border-border bg-bg px-3 font-body text-body-sm text-text">
            <input
                id="is_featured"
                name="is_featured"
                type="checkbox"
                value="1"
                @checked((bool) old('is_featured', $artwork->is_featured))
                class="h-4 w-4 rounded-sm border-border text-accent focus:ring-accent"
            />
            Tampilkan sebagai karya pilihan di beranda
        </label>
    </div>

    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="description" class="{{ $labelClass }}">Deskripsi / Catatan Kuratorial</label>
        <textarea
            id="description"
            name="description"
            rows="8"
            required
            class="w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm leading-relaxed text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        >{{ old('description', $artwork->description) }}</textarea>
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button
        type="submit"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
    >
        Simpan Karya
    </button>
    <a
        href="{{ route('admin.artworks.index') }}"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
    >
        Batal
    </a>
</div>
