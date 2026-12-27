@php
    $isEdit = $exhibition->exists;
    $statusOptions = [
        \App\Models\Exhibition::STATUS_DRAFT => 'Draf',
        \App\Models\Exhibition::STATUS_PUBLISHED => 'Terbit',
    ];
    $selectedIds = array_map('intval', (array) old('artworks', $artworkIds ?? []));
    $inputClass = 'h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-lg text-ink';
@endphp

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="title" class="{{ $labelClass }}">Judul Pameran</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $exhibition->title) }}"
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
            value="{{ old('slug', $exhibition->slug) }}"
            maxlength="255"
            placeholder="Dibuat otomatis dari judul"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="status" class="{{ $labelClass }}">Status Publikasi</label>
        <select id="status" name="status" required class="{{ $inputClass }}">
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $exhibition->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="start_date" class="{{ $labelClass }}">Tanggal Mulai</label>
        <input
            id="start_date"
            name="start_date"
            type="date"
            value="{{ old('start_date', $exhibition->start_date?->toDateString()) }}"
            required
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="end_date" class="{{ $labelClass }}">Tanggal Selesai</label>
        <input
            id="end_date"
            name="end_date"
            type="date"
            value="{{ old('end_date', $exhibition->end_date?->toDateString()) }}"
            required
            class="{{ $inputClass }}"
        />
        <p class="font-body text-body-sm text-text-muted">Tidak boleh lebih awal dari tanggal mulai.</p>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="location" class="{{ $labelClass }}">Lokasi</label>
        <input
            id="location"
            name="location"
            type="text"
            value="{{ old('location', $exhibition->location) }}"
            required
            maxlength="255"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="poster" class="{{ $labelClass }}">Poster <span class="font-body text-body-sm text-text-muted">(jpg, png, webp; maks. 2 MB)</span></label>
        <input
            id="poster"
            name="poster"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            @if (! $isEdit) required @endif
            class="block w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm text-ink file:mr-3 file:rounded-sm file:border-0 file:bg-sand file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-ink focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        />
        @if ($isEdit && $exhibition->poster)
            <span class="break-all font-body text-body-sm text-text-muted">Poster saat ini: {{ $exhibition->poster }}</span>
        @endif
    </div>

    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="description" class="{{ $labelClass }}">Deskripsi</label>
        <textarea
            id="description"
            name="description"
            rows="8"
            required
            class="w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm leading-relaxed text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        >{{ old('description', $exhibition->description) }}</textarea>
        <p class="font-body text-body-sm text-text-muted">Pisahkan setiap paragraf dengan baris kosong.</p>
    </div>

    <fieldset class="flex flex-col gap-3 lg:col-span-2">
        <legend class="{{ $labelClass }}">Karya dalam Pameran</legend>
        <input type="hidden" name="artworks_clear" value="1" />
        <div class="grid max-h-80 grid-cols-1 gap-2 overflow-y-auto rounded-card border border-border bg-bg p-3 sm:grid-cols-2">
            @forelse ($artworks as $artwork)
                <label class="flex cursor-pointer items-start gap-2.5 rounded-sm border border-border bg-surface px-3 py-2.5 font-body text-body-sm text-text">
                    <input
                        type="checkbox"
                        name="artworks[]"
                        value="{{ $artwork->id }}"
                        @checked(in_array((int) $artwork->id, $selectedIds, true))
                        class="mt-0.5 h-4 w-4 rounded-sm border-border text-accent focus:ring-accent"
                    />
                    <span class="min-w-0">
                        <span class="block font-label text-label-lg text-ink">{{ $artwork->title }}</span>
                        <span class="block break-words text-text-muted">{{ $artwork->artist }} · {{ $artwork->category }}</span>
                    </span>
                </label>
            @empty
                <p class="font-body text-body-sm text-text-muted">Belum ada karya yang dapat dipilih.</p>
            @endforelse
        </div>
    </fieldset>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button
        type="submit"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
    >
        Simpan Pameran
    </button>
    <a
        href="{{ route('admin.exhibitions.index') }}"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
    >
        Batal
    </a>
</div>
