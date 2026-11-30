@props(['rare'])

@php
    $currency = match ($rare->currency_type) {
        0 => ['name' => __('Duckets'), 'icon' => 'duckets'],
        5 => ['name' => __('Diamonds'), 'icon' => 'diamonds'],
        default => ['name' => __('Other'), 'icon' => null],
    };
@endphp

<span {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2 text-sm leading-[1.4]']) }}>
    <span class="flex items-center gap-1.5 bg-[#ffb900] py-0.5 pr-3 pl-1.5 text-black">
        <img class="size-4 object-contain [image-rendering:pixelated]" src="{{ asset('assets/images/icons/currency/credits.png') }}" alt="">
        {{ $rare->credit_value ?? 0 }} {{ __('credits') }}
    </span>

    <span @class(['flex items-center gap-1.5 bg-[#0e3955] py-0.5 pr-3 text-white', 'pl-1.5' => $currency['icon'], 'pl-3' => ! $currency['icon']])>
        @if ($currency['icon'])
            <img class="size-4 object-contain [image-rendering:pixelated]" src="{{ asset('assets/images/icons/currency/' . $currency['icon'] . '.png') }}" alt="">
        @endif
        {{ $rare->currency_value ?? 0 }} {{ $currency['name'] }}
    </span>
</span>
