@props([
    'path' => null,
    'alt' => '',
])

@php
    $disk = (string) config('portal.media_disk', 'public');
    $path = is_string($path) ? trim($path) : '';
    $url = null;

    if ($path !== '') {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            $url = $path;
        } elseif (file_exists(public_path('images/'.$path))) {
            $url = asset('images/'.$path);
        } else {
            $url = \Illuminate\Support\Facades\Storage::disk($disk)->url($path);
        }
    }
@endphp

@if ($url !== null)
    <img src="{{ $url }}" alt="{{ $alt }}" {{ $attributes }} />
@endif
