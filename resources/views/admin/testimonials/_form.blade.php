@php
    $isEdit = $testimonial->exists;
    $inputClass = 'h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-lg text-ink';
@endphp

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div class="flex flex-col gap-1.5">
        <label for="name" class="{{ $labelClass }}">Nama</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $testimonial->name) }}"
            required
            maxlength="255"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="status" class="{{ $labelClass }}">Status / Angkatan</label>
        <input
            id="status"
            name="status"
            type="text"
            value="{{ old('status', $testimonial->status) }}"
            required
            maxlength="255"
            placeholder="Alumni Seni Rupa 2021"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="photo" class="{{ $labelClass }}">Foto <span class="font-body text-body-sm text-text-muted">(jpg, png, webp; maks. 2 MB)</span></label>
        <input
            id="photo"
            name="photo"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="block w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm text-ink file:mr-3 file:rounded-sm file:border-0 file:bg-sand file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-ink focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        />
        @if ($isEdit && $testimonial->photo)
            <span class="break-all font-body text-body-sm text-text-muted">Foto saat ini: {{ $testimonial->photo }}</span>
        @endif
    </div>

    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="content" class="{{ $labelClass }}">Isi Testimoni</label>
        <textarea
            id="content"
            name="content"
            rows="6"
            required
            class="w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm leading-relaxed text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        >{{ old('content', $testimonial->content) }}</textarea>
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button
        type="submit"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
    >
        Simpan Testimoni
    </button>
    <a
        href="{{ route('admin.testimonials.index') }}"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
    >
        Batal
    </a>
</div>
