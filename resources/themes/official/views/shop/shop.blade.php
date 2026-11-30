@php
    $active = request()->route('category');
    $activeSlug = $active?->slug ?? '';
    $activeName = $active?->name ?? __('All packages');
    $links = collect([['slug' => '', 'name' => __('All'), 'icon' => null, 'url' => route('shop.index')]])
        ->concat($categories->map(fn ($category): array => [
            'slug' => $category->slug,
            'name' => $category->name,
            'icon' => $category->icon,
            'url' => route('shop.index', $category->slug),
        ]));
@endphp

<x-app-layout>
    @push('title', __('Shop'))

    <div class="mb-6 flex flex-col gap-3 min-[959px]:flex-row min-[959px]:items-end min-[959px]:justify-between min-[959px]:gap-6">
        <h1 class="font-ubuntu-condensed m-0 text-4xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
            {{ __('Shop') }}
        </h1>

        <nav aria-label="{{ __('Store categories') }}">
            <ul class="m-0 flex list-none flex-wrap gap-y-1.5 p-0 text-sm leading-[1.4] min-[959px]:justify-end">
                @foreach ($links as $link)
                    <li class="flex items-center [&:not(:last-child)]:after:mx-3 [&:not(:last-child)]:after:inline-block [&:not(:last-child)]:after:h-[1em] [&:not(:last-child)]:after:w-0.5 [&:not(:last-child)]:after:bg-white [&:not(:last-child)]:after:content-['']">
                        <a
                            href="{{ $link['url'] }}"
                            @class([
                                'flex items-center gap-1.5 border-b text-white hover:border-white',
                                'border-white' => $link['slug'] === $activeSlug,
                                'border-transparent' => $link['slug'] !== $activeSlug,
                            ])
                            @if ($link['slug'] === $activeSlug) aria-current="page" @endif
                        >
                            @if ($link['icon'])
                                <img class="max-h-[18px] max-w-[18px] object-contain [image-rendering:pixelated]" src="{{ $link['icon'] }}" alt="">
                            @endif
                            {{ $link['name'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>

    <div role="note" class="mb-6 flex flex-col gap-3 rounded-[3px] border-2 border-solid border-[#ffb900] bg-[#ffb900]/15 p-4 min-[767px]:flex-row min-[767px]:items-center min-[767px]:gap-4">
        <span class="font-ubuntu-condensed grid size-9 shrink-0 place-items-center rounded-full bg-[#ffb900] text-2xl leading-none text-black" aria-hidden="true">!</span>

        <div class="min-w-0 flex-1 leading-[1.4]">
            <p class="m-0 font-bold text-white">{{ __('Read the shop terms before you buy') }}</p>
            <p class="m-0 mt-0.5 text-[#cfe8f5]">
                {{ __('Purchases support :hotel and give you furni and currency in the hotel as a thank you. They are not refundable.', ['hotel' => setting('hotel_name')]) }}
            </p>
        </div>

        <button
            type="button"
            class="shrink-0 cursor-pointer self-start rounded-[5px] border-2 border-solid border-[#ffea00] bg-[#ffb900] px-4 py-2 text-sm leading-[1.2] font-normal text-black uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#fffd70] hover:bg-[#ffd400] active:translate-y-0.5 active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] min-[767px]:self-center"
            x-data
            x-on:click="$dispatch('open-modal', 'official-shop-terms')"
        >
            {{ __('Read the terms') }}
        </button>
    </div>

    <x-official.shop.terms />

    @auth
        <x-official.shop.purchase-modal />
    @endauth

    <div class="grid grid-cols-1 gap-6 min-[959px]:grid-cols-[minmax(0,1fr)_304px] min-[959px]:grid-rows-[auto_auto_1fr]">
        @auth
            <x-official.shop.purse class="min-[959px]:col-start-2 min-[959px]:row-start-1" />
        @endauth

        <section class="rounded-[3px] bg-[#103960] p-3 min-[532px]:p-6 min-[959px]:col-start-1 min-[959px]:row-span-3 min-[959px]:row-start-1">
            <h2 class="font-ubuntu-condensed m-0 mb-6 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                {{ $activeName }}
            </h2>

            @if ($shopPackages->isNotEmpty())
                <div class="grid animate-[official-swap_220ms_ease-out] grid-cols-1 gap-x-6 gap-y-8 motion-reduce:animate-none min-[532px]:grid-cols-2 min-[767px]:grid-cols-3 min-[959px]:grid-cols-2 min-[1199px]:grid-cols-3">
                    @foreach ($shopPackages as $shopPackage)
                        <x-shop.package-card :package="$shopPackage" />
                    @endforeach
                </div>
            @else
                <p class="m-0 py-6 text-center leading-[1.4]">
                    {{ __('There are no packages in this category yet.') }}
                </p>
            @endif
        </section>

        @auth
            <x-official.shop.voucher class="min-[959px]:col-start-2 min-[959px]:row-start-2" />
        @endauth
    </div>
</x-app-layout>
