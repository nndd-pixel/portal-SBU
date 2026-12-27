@php
    $isEdit = $program->exists;
    $inputClass = 'h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-lg text-ink';
@endphp

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="name" class="{{ $labelClass }}">Nama Program Studi</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $program->name) }}"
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
            value="{{ old('slug', $program->slug) }}"
            maxlength="255"
            placeholder="Dibuat otomatis dari nama"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="degree" class="{{ $labelClass }}">Jenjang</label>
        <input
            id="degree"
            name="degree"
            type="text"
            value="{{ old('degree', $program->degree) }}"
            required
            maxlength="255"
            placeholder="Sarjana (S1)"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="accreditation" class="{{ $labelClass }}">Akreditasi</label>
        <input
            id="accreditation"
            name="accreditation"
            type="text"
            value="{{ old('accreditation', $program->accreditation) }}"
            required
            maxlength="255"
            placeholder="Akreditasi Unggul"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="image" class="{{ $labelClass }}">Gambar <span class="font-body text-body-sm text-text-muted">(opsional; jpg, png, webp; maks. 2 MB)</span></label>
        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="block w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm text-ink file:mr-3 file:rounded-sm file:border-0 file:bg-sand file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-ink focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        />
        @if ($isEdit && $program->image)
            <span class="break-all font-body text-body-sm text-text-muted">Gambar saat ini: {{ $program->image }}</span>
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
        >{{ old('description', $program->description) }}</textarea>
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button
        type="submit"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
    >
        Simpan Program Studi
    </button>
    <a
        href="{{ route('admin.study-programs.index') }}"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
    >
        Batal
    </a>
</div>
