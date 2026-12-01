@php
    $icons = [
        'home' => ['-552px -359px', '-278px -461px', '-576px -359px', '-301px -461px', '-354px -286px', '-324px -461px'],
        'community' => ['-434px -588px', '-347px -461px', '-458px -588px', '-370px -461px', '-482px -588px', '-393px -461px'],
        'shop' => ['-602px -588px', '-508px -461px', '-626px -588px', '-531px -461px', '-650px -588px', '-554px -461px'],
        'help' => ['-506px -588px', '-416px -461px', '-530px -588px', '-439px -461px', '-554px -588px', '-462px -461px'],
    ];

    $links = [
        [__('Home'), auth()->check() ? route('me.show') : route('welcome'), 'home', auth()->check() ? ['me.*', 'home.*', 'draw-badge', 'logo-generator.*', 'settings.*'] : ['welcome']],
        [__('Community'), route('article.index'), 'community', ['article.*', 'photos.*', 'staff.*', 'teams.*', 'team-applications.*', 'staff-applications.*', 'values.*']],
        [__('Shop'), route('shop.index'), 'shop', ['shop.*']],
        [__('Help center'), route('help-center.index'), 'help', ['help-center.*']],
        [__('Leaderboard'), route('leaderboard.index'), 'shop', ['leaderboard.*']],
    ];

    $arrowButton = "relative mt-[7px] mb-3 inline-block rounded-l-[5px] rounded-r-none border-2 border-r border-solid px-3 py-1.5 text-sm leading-[1.2] font-normal uppercase drop-shadow-[-1px_4px_0_rgba(0,0,0,0.3)] before:absolute before:-top-0.5 before:-right-[41px] before:block before:border-[20px] before:border-solid before:border-transparent before:content-[''] after:absolute after:top-0 after:-right-9 after:block after:border-[18px] after:border-solid after:border-transparent after:content-[''] active:translate-y-0.5 active:drop-shadow-[-1px_2px_0_rgba(0,0,0,0.3)]";
@endphp

<nav
    {{ $attributes->class(["relative z-[100] bg-white/90 before:absolute before:-bottom-0.5 before:block before:h-0.5 before:w-full before:bg-[linear-gradient(rgba(0,0,0,0.3),transparent)] before:content-['']"]) }}
    aria-label="{{ __('Main menu') }}"
    x-data="{ menuOpen: false }"
    x-on:keydown.escape.window="menuOpen = false"
>
    <div class="mx-auto flex h-[50px] items-center px-3 min-[767px]:hidden">
        <button
            type="button"
            class="font-ubuntu-condensed flex cursor-pointer items-center gap-2 border-0 bg-transparent p-1 text-lg leading-none text-[#036] uppercase hover:text-[#09c]"
            aria-controls="official-mobile-menu"
            aria-expanded="false"
            :aria-expanded="menuOpen"
            x-on:click="menuOpen = true"
        >
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            {{ __('Menu') }}
        </button>
    </div>

    <ul class="m-0 mx-auto flex min-h-[70px] max-[766px]:hidden w-full max-w-[1200px] list-none items-center justify-around px-3 py-0 min-[767px]:flex-wrap min-[767px]:gap-y-1.5 min-[767px]:py-1.5 min-[1199px]:flex-nowrap min-[1199px]:justify-between">
        @foreach ($links as [$label, $href, $icon, $group])
            @php
                $active = request()->routeIs(...$group);
                $sprite = $icons[$icon];
            @endphp

            <li class="px-1.5 text-center min-[1199px]:text-left">
                <a
                    href="{{ $href }}"
                    @if ($active) aria-current="page" @endif
                    @class([
                        'group font-ubuntu-condensed block text-xs leading-[1.4] uppercase hover:text-[#999] active:text-[#09c] min-[1199px]:flex min-[1199px]:items-center min-[1199px]:text-xl',
                        'text-[#09c]' => $active,
                        'text-[#036]' => ! $active,
                    ])
                >
                    <span
                        class="official-sprite mx-auto mb-[3px] block size-[22px] align-middle [--sprite:var(--icon)] [--sprite-2x:var(--icon-2x)] group-hover:[--sprite:var(--icon-hover)] group-hover:[--sprite-2x:var(--icon-hover-2x)] min-[1199px]:mx-0 min-[1199px]:mr-1.5 min-[1199px]:mb-0 min-[1199px]:inline-block min-[1199px]:shrink-0"
                        style="--icon: {{ $active ? $sprite[4] : $sprite[0] }}; --icon-2x: {{ $active ? $sprite[5] : $sprite[1] }}; --icon-hover: {{ $sprite[2] }}; --icon-hover-2x: {{ $sprite[3] }}"
                        aria-hidden="true"
                    ></span>
                    {{ $label }}
                </a>
            </li>
        @endforeach

        @auth
            <li class="hidden pl-1.5 text-left min-[767px]:list-item min-[767px]:pr-0">
                @if (config('habbo.client.air_enabled'))
                    <a href="{{ route('air-client') }}" data-turbolinks="false" class="{{ $arrowButton }} mr-[19px] border-[#ffea00] bg-[#ffb900] text-black before:border-l-[#ffea00] after:border-l-[#ffb900] hover:border-[#fffd70] hover:bg-[#ffd400] hover:text-black hover:before:border-l-[#fffd70] hover:after:border-l-[#ffd400] active:border-[#ffce37] active:bg-[#f89400] active:before:border-l-[#ffce37] active:after:border-l-[#f89400]">
                        <span class="relative block pr-[27px] text-right leading-[26px]">
                            {{ __('Play in app') }}
                            <x-official.sprite class="absolute top-1/2 right-0 -mt-[13px] block h-[26px] w-[21px]" at="-1188px -1084px" retina="-232px -461px" />
                        </span>
                    </a>
                @endif

                <a href="{{ route('nitro-client') }}" data-turbolinks="false" class="{{ $arrowButton }} mr-[19px] ml-1.5 border-[#8eda55] bg-[#00813e] text-white before:border-l-[#8eda55] after:border-l-[#00813e] hover:border-[#b9f373] hover:bg-[#00ab54] hover:text-white hover:before:border-l-[#b9f373] hover:after:border-l-[#00ab54] active:border-[#5abb37] active:bg-[#006743] active:before:border-l-[#5abb37] active:after:border-l-[#006743]">
                    <span class="relative block pr-[27px] text-right leading-[26px]">
                        {{ __('Play in browser') }}
                        <x-official.sprite class="absolute top-1/2 right-0 -mt-[13px] block h-[26px] w-[21px]" at="-1188px -1084px" retina="-232px -461px" />
                    </span>
                </a>
            </li>
        @endauth

        <li class="px-1.5">
            <x-official.language-menu />
        </li>
    </ul>

    <template x-teleport="body">
        <div x-show="menuOpen" x-cloak class="fixed inset-0 z-[1050] min-[767px]:hidden">
            <div
                x-show="menuOpen"
                x-transition.opacity.duration.200ms
                class="absolute inset-0 bg-[#1a1a1a]/60 backdrop-blur-[2px]"
                x-on:click="menuOpen = false"
            ></div>

            <div
                id="official-mobile-menu"
                role="dialog"
                aria-modal="true"
                aria-label="{{ __('Menu') }}"
                x-show="menuOpen"
                x-trap.noscroll="menuOpen"
                x-transition:enter="transition duration-200 ease-out"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition duration-150 ease-in"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="official-page font-ubuntu absolute inset-y-0 left-0 flex w-[min(300px,85vw)] flex-col overflow-y-auto bg-[#ececec] shadow-[4px_0_12px_rgba(0,0,0,0.35)]"
            >
                <div class="flex min-h-[70px] items-center justify-between gap-3 bg-[#069] px-4">
                    <img src="{{ setting('cms_logo') }}" alt="{{ setting('hotel_name') }}" class="max-h-[46px] [image-rendering:pixelated]">

                    <button
                        type="button"
                        class="flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-full border-2 border-solid border-white/70 bg-transparent p-0 text-white hover:bg-white/10"
                        aria-label="{{ __('Close') }}"
                        x-on:click="menuOpen = false"
                    >
                        <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                        </svg>
                    </button>
                </div>

                <ul class="m-0 list-none p-0 py-2">
                    @foreach ($links as [$label, $href, $icon, $group])
                        @php
                            $active = request()->routeIs(...$group);
                            $sprite = $icons[$icon];
                        @endphp

                        <li>
                            <a
                                href="{{ $href }}"
                                @if ($active) aria-current="page" @endif
                                @class([
                                    'group font-ubuntu-condensed flex items-center gap-3 border-l-4 border-solid px-4 py-3 text-xl leading-none uppercase hover:bg-black/5',
                                    'border-[#09c] bg-white/70 text-[#09c]' => $active,
                                    'border-transparent text-[#036]' => ! $active,
                                ])
                            >
                                <span
                                    class="official-sprite block size-[22px] shrink-0 [--sprite:var(--icon)] [--sprite-2x:var(--icon-2x)] group-hover:[--sprite:var(--icon-hover)] group-hover:[--sprite-2x:var(--icon-hover-2x)]"
                                    style="--icon: {{ $active ? $sprite[4] : $sprite[0] }}; --icon-2x: {{ $active ? $sprite[5] : $sprite[1] }}; --icon-hover: {{ $sprite[2] }}; --icon-hover-2x: {{ $sprite[3] }}"
                                    aria-hidden="true"
                                ></span>
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                @auth
                    <div class="flex flex-col gap-2 border-t border-solid border-black/10 px-4 py-4">
                        @if (config('habbo.client.air_enabled'))
                            <a href="{{ route('air-client') }}" data-turbolinks="false" class="font-ubuntu-condensed block rounded-[5px] border-2 border-solid border-[#ffea00] bg-[#ffb900] px-3 py-2 text-center text-lg leading-[1.2] text-black uppercase shadow-[0_3px_0_rgba(0,0,0,0.3)] hover:bg-[#ffd400] hover:text-black">
                                {{ __('Play in app') }}
                            </a>
                        @endif

                        <a href="{{ route('nitro-client') }}" data-turbolinks="false" class="font-ubuntu-condensed block rounded-[5px] border-2 border-solid border-[#8eda55] bg-[#00813e] px-3 py-2 text-center text-lg leading-[1.2] text-white uppercase shadow-[0_3px_0_rgba(0,0,0,0.3)] hover:bg-[#00ab54] hover:text-white">
                            {{ __('Play in browser') }}
                        </a>
                    </div>
                @endauth

                <div class="border-t border-solid border-black/10 py-3">
                    <h2 class="font-ubuntu-condensed m-0 px-5 pb-1 text-sm font-normal text-[#5a7a93] uppercase">{{ __('Language') }}</h2>
                    <x-official.language-menu list />
                </div>
            </div>
        </div>
    </template>
</nav>
