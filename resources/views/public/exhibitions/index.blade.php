@php
    $statusTabs = [
        'berlangsung' => ['label' => 'Berlangsung', 'panel' => 'panel-berlangsung'],
        'akan-datang' => ['label' => 'Akan Datang', 'panel' => 'panel-akan-datang'],
        'selesai' => ['label' => 'Selesai', 'panel' => 'panel-selesai'],
    ];

    $initialTab = 'berlangsung';
    foreach ($statusTabs as $statusKey => $tab) {
        if ($grouped[$statusKey]->isNotEmpty()) {
            $initialTab = $statusKey;
            break;
        }
    }
@endphp

<x-layout
    title="Agenda Pameran"
    description="Jadwal pameran seni rupa, pentas tari, dan program kuratorial terbuka di Galeri Utama, Teater Arena, dan Pendopo Kriya INSBUD."
>
    <section class="border-b border-border bg-sand py-10 sm:py-12">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-4 px-4 sm:px-6">
            <div>
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-ink">
                    Agenda Pameran
                </h1>
                <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
            </div>
            <p class="max-w-prose font-body text-body-md text-text text-pretty">
                Jadwal pameran seni rupa, pentas tari, dan program kuratorial terbuka di Galeri Utama, Teater Arena, dan Pendopo Kriya INSBUD.
            </p>
        </div>
    </section>

    <section class="bg-bg py-section-md lg:py-section-lg" x-data="{ tab: '{{ $initialTab }}' }">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
            <div
                role="tablist"
                aria-label="Status pameran"
                class="scrollbar-none -mx-4 mb-10 flex items-center gap-6 overflow-x-auto border-b border-border px-4 sm:mx-0 sm:gap-8 sm:px-0"
            >
                @foreach ($statusTabs as $statusKey => $tab)
                    @php
                        $count = $grouped[$statusKey]->count();
                    @endphp

                    <button
                        type="button"
                        role="tab"
                        id="tab-{{ $statusKey }}"
                        aria-controls="{{ $tab['panel'] }}"
                        :aria-selected="(tab === '{{ $statusKey }}').toString()"
                        @click="tab = '{{ $statusKey }}'"
                        class="-mb-px flex shrink-0 items-center gap-2 whitespace-nowrap border-b-2 pb-3.5 font-label text-label-lg transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-bg"
                        :class="tab === '{{ $statusKey }}' ? 'border-accent text-accent' : 'border-transparent text-text-muted hover:text-ink'"
                    >
                        {{ $tab['label'] }}
                        <span class="font-label text-label-sm" :class="tab === '{{ $statusKey }}' ? 'text-accent' : 'text-text-muted'">
                            ({{ $count }})
                        </span>
                    </button>
                @endforeach
            </div>

            @foreach ($statusTabs as $statusKey => $tab)
                <div
                    id="{{ $tab['panel'] }}"
                    role="tabpanel"
                    aria-labelledby="tab-{{ $statusKey }}"
                    x-show="tab === '{{ $statusKey }}'"
                    @if ($initialTab !== $statusKey) x-cloak @endif
                >
                    @if ($grouped[$statusKey]->isNotEmpty())
                        <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($grouped[$statusKey] as $exhibition)
                                <x-exhibition-card :exhibition="$exhibition" />
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center gap-3 rounded-card border border-dashed border-border bg-surface px-4 py-16 text-center">
                            <x-icon name="calendar" class="h-12 w-12 text-text-muted" />
                            <p class="font-headline text-headline-sm text-ink">Belum ada pameran</p>
                            <p class="max-w-md font-body text-body-sm text-text-muted text-pretty">
                                Belum ada pameran dengan status {{ strtolower($tab['label']) }} saat ini. Silakan kunjungi tab lain untuk melihat jadwal pameran lainnya.
                            </p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
