@php
    $tabs = [
        [__('Account'), route('settings.account.show'), 'settings.account.*'],
        [__('Password'), route('settings.password.show'), 'settings.password.*'],
        [__('Two-factor'), route('settings.two-factor'), 'settings.two-factor'],
        [__('Session logs'), route('settings.session-logs'), 'settings.session-logs'],
    ];

    $active = collect($tabs)->first(fn (array $tab): bool => request()->routeIs($tab[2])) ?? $tabs[0];
@endphp

<div class="-mx-3 -mt-6 mb-6 bg-[#001726] shadow-[0_0_0_100vmax_#001726] [clip-path:inset(0_-100vmax)]">
    <h1 class="font-ubuntu-condensed m-0 px-3 pt-3 text-center text-4xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)] min-[1199px]:text-left">
        {{ __('Settings') }}
    </h1>

    <nav class="block bg-[#001726] uppercase" x-data="{ open: false }" aria-label="{{ __('Settings') }}">
        <div class="mx-auto max-w-[1200px] px-3">
            <button
                type="button"
                class="flex h-[50px] w-full cursor-pointer items-center justify-center border-0 bg-transparent p-0 text-base text-white uppercase min-[1199px]:hidden"
                :aria-expanded="open"
                aria-expanded="false"
                x-on:click="open = !open"
            >
                <span class="relative pr-6 text-right leading-[22px]">
                    {{ $active[0] }}
                    <x-official.sprite class="absolute top-1/2 right-0 -mt-[9px] block size-[18px] transition-transform duration-300" x-bind:class="{ 'rotate-180': open }" at="-212px -612px" retina="-431px -297px" />
                </span>
            </button>

            <ul
                class="m-0 max-h-0 list-none overflow-hidden p-0 transition-[max-height] duration-150 ease-out min-[1199px]:flex min-[1199px]:max-h-[50px]! min-[1199px]:items-center min-[1199px]:justify-start"
                :class="{ 'max-h-[400px]!': open }"
            >
                @foreach ($tabs as [$label, $url, $pattern])
                    <li class="flex h-[50px] items-center min-[1199px]:[&:not(:last-child)]:after:mx-6 min-[1199px]:[&:not(:last-child)]:after:inline-block min-[1199px]:[&:not(:last-child)]:after:h-[1em] min-[1199px]:[&:not(:last-child)]:after:w-0.5 min-[1199px]:[&:not(:last-child)]:after:bg-[#406180] min-[1199px]:[&:not(:last-child)]:after:align-text-bottom min-[1199px]:[&:not(:last-child)]:after:content-['']">
                        <a
                            href="{{ $url }}"
                            @if (request()->routeIs($pattern)) aria-current="page" @endif
                            class="block w-full text-base leading-[50px] whitespace-nowrap text-white hover:text-[#406180]!"
                        >
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
</div>
