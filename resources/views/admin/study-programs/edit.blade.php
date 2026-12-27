<x-admin-layout title="Sunting Program Studi">
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-2">
            <p class="font-label text-label-sm uppercase tracking-wider text-accent">Program Studi</p>
            <h1 class="font-headline text-headline-md-mobile text-ink sm:text-headline-md">Sunting Program Studi</h1>
            <p class="max-w-2xl break-words font-body text-body-md text-text-muted">
                {{ $program->name }}
            </p>
        </header>

        <div class="rounded-card border border-border bg-surface p-5 shadow-card sm:p-6">
            <form method="POST" action="{{ route('admin.study-programs.update', $program) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.study-programs._form', ['program' => $program])
            </form>
        </div>
    </div>
</x-admin-layout>
