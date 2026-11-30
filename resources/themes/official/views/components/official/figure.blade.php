@props(['look', 'name' => '', 'wave' => false, 'query' => 'direction=3&head_direction=3'])

@php
    $base = setting('avatar_imager') . $look . '&' . $query;
@endphp

{{-- The waving image is animated; fall back to the still pose if it fails to load. --}}
<img
    src="{{ $wave ? $base . '&action=wav' : $base }}"
    @if ($wave) onerror="this.onerror = null; this.src = @js($base)" @endif
    alt="{{ $name }}"
    {{ $attributes->merge(['class' => 'max-w-none [image-rendering:pixelated]']) }}
>
