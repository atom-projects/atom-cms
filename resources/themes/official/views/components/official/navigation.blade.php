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

<nav {{ $attributes->class(["relative z-[100] bg-white/90 before:absolute before:-bottom-0.5 before:block before:h-0.5 before:w-full before:bg-[linear-gradient(rgba(0,0,0,0.3),transparent)] before:content-['']"]) }} aria-label="{{ __('Main menu') }}">
    <ul class="m-0 mx-auto flex min-h-[70px] w-full max-w-[1200px] list-none items-center justify-around px-3 py-0 min-[767px]:flex-wrap min-[767px]:gap-y-1.5 min-[767px]:py-1.5 min-[1199px]:flex-nowrap min-[1199px]:justify-between">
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
</nav>
