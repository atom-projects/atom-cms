@props(['value' => null])

@if ($value)
    <time datetime="{{ $value->toIso8601String() }}" {{ $attributes }}>{{ $value->translatedFormat('M j, Y') }}</time>
@endif
