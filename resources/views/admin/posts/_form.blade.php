@php
    $typeOptions = [
        \App\Models\Post::TYPE_NEWS => 'Berita',
        \App\Models\Post::TYPE_ANNOUNCEMENT => 'Pengumuman',
    ];

    $statusOptions = [
        \App\Models\Post::STATUS_DRAFT => 'Draf',
        \App\Models\Post::STATUS_PUBLISHED => 'Terbit',
    ];

    $inputClass = 'h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-lg text-ink';
@endphp

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="title" class="{{ $labelClass }}">Judul</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $post->title) }}"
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
            value="{{ old('slug', $post->slug) }}"
            maxlength="255"
            placeholder="Dibuat otomatis dari judul"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="type" class="{{ $labelClass }}">Jenis Konten</label>
        <select id="type" name="type" required class="{{ $inputClass }}">
            @foreach ($typeOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $post->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="status" class="{{ $labelClass }}">Status</label>
        <select id="status" name="status" required class="{{ $inputClass }}">
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $post->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="image" class="{{ $labelClass }}">Gambar <span class="font-body text-body-sm text-text-muted">(jpg, png, webp; maks. 2 MB)</span></label>
        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="block w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm text-ink file:mr-3 file:rounded-sm file:border-0 file:bg-sand file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-ink focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        />
        @if ($post->exists && $post->image)
            <span class="break-all font-body text-body-sm text-text-muted">Gambar saat ini: {{ $post->image }}</span>
        @endif
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="published_at" class="{{ $labelClass }}">Tanggal Terbit</label>
        <input
            id="published_at"
            name="published_at"
            type="datetime-local"
            value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="expired_at" class="{{ $labelClass }}">Tanggal Kedaluwarsa <span class="font-body text-body-sm text-text-muted">(opsional, khusus pengumuman)</span></label>
        <input
            id="expired_at"
            name="expired_at"
            type="datetime-local"
            value="{{ old('expired_at', $post->expired_at?->format('Y-m-d\TH:i')) }}"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5 lg:col-span-2">
        <label for="content" class="{{ $labelClass }}">Isi Konten</label>
        <textarea
            id="content"
            name="content"
            rows="10"
            required
            class="w-full rounded-sm border border-border bg-bg px-3 py-2.5 text-body-sm leading-relaxed text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
        >{{ old('content', $post->content) }}</textarea>
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button
        type="submit"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
    >
        Simpan Konten
    </button>
    <a
        href="{{ route('admin.posts.index') }}"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
    >
        Batal
    </a>
</div>
