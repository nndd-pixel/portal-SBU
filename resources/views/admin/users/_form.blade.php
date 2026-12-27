@php
    $roleLabels = [
        \App\Models\User::ROLE_ADMIN => 'Admin',
        \App\Models\User::ROLE_EDITOR => 'Editor',
    ];

    $isEdit = $user->exists;
    $inputClass = 'h-11 w-full rounded-sm border border-border bg-bg px-3 text-body-sm text-ink placeholder:text-text-muted focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent';
    $labelClass = 'font-label text-label-lg text-ink';
@endphp

<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div class="flex flex-col gap-1.5">
        <label for="name" class="{{ $labelClass }}">Nama Lengkap</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $user->name) }}"
            required
            maxlength="255"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="email" class="{{ $labelClass }}">Email</label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email', $user->email) }}"
            required
            maxlength="255"
            autocomplete="off"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="role" class="{{ $labelClass }}">Peran</label>
        <select id="role" name="role" required class="{{ $inputClass }}">
            @foreach ($roleLabels as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role ?? \App\Models\User::ROLE_EDITOR) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="font-body text-body-sm text-text-muted">
            Admin dapat mengelola semua modul. Editor hanya dapat mengelola berita dan pengumuman.
        </p>
    </div>

    <div class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Status Akun</span>
        <input type="hidden" name="is_active" value="0" />
        <label for="is_active" class="flex min-h-[44px] cursor-pointer items-center gap-2.5 rounded-sm border border-border bg-bg px-3 font-body text-body-sm text-text">
            <input
                id="is_active"
                name="is_active"
                type="checkbox"
                value="1"
                @checked((bool) old('is_active', $isEdit ? $user->is_active : true))
                class="h-4 w-4 rounded-sm border-border text-accent focus:ring-accent"
            />
            Akun aktif (dapat digunakan untuk masuk)
        </label>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="password" class="{{ $labelClass }}">
            Kata Sandi
            @if ($isEdit)
                <span class="font-body text-body-sm text-text-muted">(kosongkan jika tidak diubah)</span>
            @endif
        </label>
        <input
            id="password"
            name="password"
            type="password"
            @if (! $isEdit) required @endif
            autocomplete="new-password"
            placeholder="Minimal 8 karakter"
            class="{{ $inputClass }}"
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="password_confirmation" class="{{ $labelClass }}">Konfirmasi Kata Sandi</label>
        <input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            @if (! $isEdit) required @endif
            autocomplete="new-password"
            placeholder="Ulangi kata sandi"
            class="{{ $inputClass }}"
        />
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button
        type="submit"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card bg-accent px-6 py-2.5 font-label text-label-lg text-on-accent transition-colors duration-200 hover:bg-accent-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
    >
        Simpan Pengguna
    </button>
    <a
        href="{{ route('admin.users.index') }}"
        class="inline-flex min-h-[44px] items-center justify-center rounded-card border border-border bg-surface px-6 py-2.5 font-label text-label-lg text-ink transition-colors duration-200 hover:bg-sand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
    >
        Batal
    </a>
</div>
