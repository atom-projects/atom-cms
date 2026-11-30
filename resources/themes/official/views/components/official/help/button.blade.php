@props(['color' => 'blue', 'small' => false, 'href' => null, 'type' => 'submit'])

@php
    $classes = [
        'inline-flex min-h-0 cursor-pointer items-center justify-center gap-2 rounded-[5px] border-2 border-solid font-normal uppercase no-underline! shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] active:translate-y-0.5 active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] disabled:cursor-not-allowed disabled:opacity-40',
        $small ? 'px-3 py-1.5 text-sm leading-[1.4]' : 'px-6 py-3 text-base leading-[1.2]',
        match ($color) {
            'green' => 'border-[#8eda55] bg-[#00813e] text-white! hover:border-[#b9f373] hover:bg-[#00ab54] active:border-[#5abb37] active:bg-[#006743]',
            'yellow' => 'border-[#ffea00] bg-[#ffb900] text-black! hover:border-[#fffd70] hover:bg-[#ffd400] active:border-[#ffce37] active:bg-[#f89400]',
            'red' => 'border-[#e2407e] bg-[#b00049] text-white! hover:border-[#f56b9f] hover:bg-[#cc0b58] active:border-[#a8325e] active:bg-[#82003a]',
            default => 'border-[#2a9cde] bg-[#0f7dbc] text-white! hover:border-[#53bdf9] hover:bg-[#2a9cde] active:border-[#1e7b9e] active:bg-[#084d74]',
        },
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
