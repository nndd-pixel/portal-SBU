@props(['title', 'as' => 'h2', 'align' => 'left', 'id' => null])

@php
    $alignment = $align === 'center' ? 'items-center text-center' : 'items-start text-left';
@endphp

<div {{ $attributes->merge(['class' => "flex flex-col {$alignment}"]) }}>
    <{{ $as }} @if ($id) id="{{ $id }}" @endif class="font-headline text-headline-md-mobile sm:text-headline-md text-ink text-balance">
        {{ $title }}
    </{{ $as }}>
    <span class="mt-3 block h-1 w-12 rounded-full bg-accent" aria-hidden="true"></span>
</div>
