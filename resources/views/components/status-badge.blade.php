@props(['status', 'label'])

@php
    $classes = match ($status) {
        'berlangsung' => 'bg-status-ongoing-bg text-status-ongoing-text',
        'akan-datang' => 'bg-status-upcoming-bg text-status-upcoming-text',
        'selesai' => 'bg-status-ended-bg text-status-ended-text',
        default => 'bg-sand text-text',
    };
@endphp

<span
    role="status"
    {{ $attributes->merge([
        'class' => "inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 font-label text-label-sm {$classes}",
    ]) }}
>
    {{ $label }}
</span>
