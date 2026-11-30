@props(['locked' => false])

<header class="block bg-[#069]">
    <div class="relative z-[200] mx-auto flex min-h-[70px] max-w-[1200px] items-center px-3 min-[767px]:py-1.5">
        <a href="{{ route('welcome') }}" class="flex h-[46px] items-center min-[767px]:h-[73px]">
            <img src="{{ config('atom.official_logo') ?: setting('cms_logo') }}" alt="{{ setting('hotel_name') }}" class="max-h-[46px] [image-rendering:pixelated] min-[767px]:max-h-[74px]">
        </a>

        @auth
            <x-official.user-menu />
        @else
            <div class="ml-auto">
                <a
                    href="{{ route('login') }}"
                    x-data
                    x-on:click.prevent="$dispatch('open-modal', 'official-login')"
                    class="font-ubuntu-condensed inline-block rounded-[3px] border-2 border-solid border-[#267b91] bg-[#02353c] px-3 py-[5px] text-base leading-[1.4] text-white uppercase shadow-[0_1px_0_2px_rgba(0,0,0,0.3)]"
                >
                    <span class="relative pl-[23px] leading-[22px]">
                        <x-official.sprite class="absolute top-1/2 left-0 -mt-[8.5px] block size-[17px]" at="-451px -612px" retina="-362px -508px" />
                        {{ __('Login') }}
                    </span>
                </a>
            </div>
        @endauth
    </div>

    <x-official.navigation />
</header>
