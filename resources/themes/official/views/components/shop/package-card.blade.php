@props(['package'])

@php
    // Coin piles from small to large, for packages without a picture.
    $piles = [
        ['-1216px -738px', '-410px -198px'],
        ['-1216px -838px', '0 -316px'],
        ['-1216px -938px', '-99px -316px'],
        ['-1216px -1038px', '-198px -316px'],
        ['-222px -1084px', '-297px -316px'],
        ['-322px -1084px', '-396px -316px'],
    ];
    $size = collect([300, 700, 1500, 2500, 5000])->search(fn (int $limit): bool => $package->price < $limit);
    $pile = $piles[$size === false ? 5 : $size];

    $image = $package->image ? Storage::url($package->image) : null;
    $price = $package->priceMoney()->formatToLocale(app()->getLocale());
    $available = $package->isAvailable();
@endphp

<article class="relative flex flex-col border-2 border-solid border-[#2685bc] bg-[#0b6395] shadow-[3px_3px_0_rgba(0,0,0,0.3)]">
    <div class="relative flex h-[132px] items-center justify-center bg-[#0e3955]">
        @if ($image)
            <img class="max-h-[98px] max-w-[80%] object-contain [image-rendering:pixelated]" src="{{ $image }}" alt="{{ $package->name }}">
        @else
            <x-official.sprite :at="$pile[0]" :retina="$pile[1]" class="block size-[98px] [image-rendering:pixelated]" />
        @endif

        @if ($package->stock !== null)
            <span class="absolute top-2 left-2 flex h-6 items-center bg-[#ffb900] px-2 text-xs leading-none text-black">
                {{ __(':stock remaining', ['stock' => $package->stock]) }}
            </span>
        @endif

        <strong class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 border-2 border-solid border-[#ffea00] bg-[#ffb900] px-3 py-1 text-base leading-[1.2] font-bold whitespace-nowrap text-black shadow-[0_2px_0_rgba(0,0,0,0.3)]">
            {{ $price }}
        </strong>
    </div>

    <div class="flex flex-1 flex-col px-3 pt-6 pb-3">
        <h3 class="font-ubuntu-condensed m-0 text-xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
            {{ $package->name }}
        </h3>

        @if ($package->description)
            <p class="m-0 mt-1.5 text-sm leading-[1.4]">{{ $package->description }}</p>
        @endif

        @if ($package->items->isNotEmpty())
            <p class="m-0 mt-3 text-sm leading-[1.4] text-white">{{ __('Includes:') }}</p>

            <ul class="m-0 mt-1 list-none p-0 pl-2 text-sm leading-[1.4] text-white [&>li]:relative [&>li]:pl-4 [&>li]:before:absolute [&>li]:before:top-[0.55em] [&>li]:before:left-0 [&>li]:before:size-1.5 [&>li]:before:bg-[#7ecaee] [&>li]:before:content-['']">
                @foreach ($package->items as $item)
                    <li>{{ $item->pivot->quantity }}x {{ $item->name }}</li>
                @endforeach
            </ul>
        @endif

        @if ($package->limit_per_user)
            <p class="m-0 mt-2 text-xs leading-[1.4] text-[#7ecaee]">
                {{ __('Limit: :limit per user', ['limit' => $package->limit_per_user]) }}
            </p>
        @endif

        @auth
            <div class="mt-auto flex pt-4">
                <button
                    type="button"
                    class="flex min-h-0 w-full cursor-pointer items-center justify-center gap-2 rounded-[5px] border-2 border-solid border-[#8eda55] bg-[#00813e] px-6 py-3 text-base leading-[1.2] font-normal text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#b9f373] hover:bg-[#00ab54] active:translate-y-0.5 active:border-[#5abb37] active:bg-[#006743] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] disabled:cursor-not-allowed disabled:opacity-40"
                    @disabled(! $available)
                    x-data
                    x-on:click="$dispatch('official-shop-purchase', @js([
                        'action' => route('shop.buy-package', $package),
                        'name' => $package->name,
                        'price' => $price,
                        'image' => $image,
                        'pile' => $pile,
                        'giftable' => (bool) $package->is_giftable,
                        'items' => $package->items->map(fn ($item): string => $item->pivot->quantity . 'x ' . $item->name)->values(),
                    ]))"
                >
                    {{ $available ? __('Buy') : __('Unavailable') }}
                </button>
            </div>
        @endauth
    </div>
</article>
