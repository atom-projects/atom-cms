@php
    $yellow = 'border-2 border-solid border-[#ffea00] bg-[#ffb900] text-xs leading-[1.2] font-normal text-black uppercase hover:border-[#fffd70] hover:bg-[#ffd400] hover:text-black active:translate-y-0.5 active:border-[#ffce37] active:bg-[#f89400]';
    $square = $yellow . ' box-border flex h-[30px] min-h-0 w-[30px] cursor-pointer items-center justify-center rounded-none p-0 shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] [&_svg]:size-4';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full overflow-hidden overscroll-none bg-[#0e151c]" data-theme="official">

<head>
    <meta charset="utf-8">
    <x-web-app.head />
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ setting('hotel_name') }} - Nitro</title>

    <link rel="preload" href="{{ asset('assets/official/fonts/UbuntuRegular-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

    @livewireStyles
    @livewireScriptConfig
    @vite(['resources/themes/' .  setting('theme') . '/css/app.css', 'resources/themes/' .  setting('theme') . '/js/app.js'], 'build/' . setting('theme'))
</head>

<body class="h-full overflow-hidden overscroll-none bg-[#0e151c] p-0" id="nitro-client" data-client-shell
    data-client-url="{{ route('nitro-client') }}"
    data-exit-urls="{{ route('logout') }} {{ route('flash-client') }}">
<main data-client-viewport class="fixed inset-0 touch-manipulation overflow-hidden overscroll-none bg-[#0e151c]">
    <div data-client-safe-area aria-hidden="true"
        class="pointer-events-none invisible fixed inset-0 pt-[env(safe-area-inset-top)] pr-[env(safe-area-inset-right)] pb-[env(safe-area-inset-bottom)] pl-[env(safe-area-inset-left)]"></div>

    @if (setting('enable_client_buttons') === '1')
        <nav
            data-client-buttons
            class="font-ubuntu absolute top-[calc(12px+env(safe-area-inset-top))] left-[calc(12px+env(safe-area-inset-left))] z-10 flex items-start gap-1 pointer-coarse:max-[600px]:hidden pointer-coarse:[@media(max-height:599px)]:hidden"
            aria-label="{{ __('Game controls') }}"
            x-data="{ fullscreen: !! document.fullscreenElement }"
            x-on:fullscreenchange.document="fullscreen = !! document.fullscreenElement"
        >
            <a
                data-turbolinks="false"
                href="{{ route('me.show') }}"
                data-client-home
                title="{{ __('Back to website') }}"
                class="{{ $yellow }} relative mr-1 ml-[14px] box-border flex h-[30px] items-center rounded-r-[5px] border-l px-1.5 py-0 leading-4 drop-shadow-[-1px_4px_0_rgba(0,0,0,0.3)] before:absolute before:-top-0.5 before:-left-[31px] before:block before:border-[15px] before:border-solid before:border-transparent before:border-r-[#ffea00] before:content-[''] after:absolute after:top-0 after:-left-[26px] after:block after:border-[13px] after:border-solid after:border-transparent after:border-r-[#ffb900] after:content-[''] hover:before:border-r-[#fffd70] hover:after:border-r-[#ffd400] active:drop-shadow-[-1px_2px_0_rgba(0,0,0,0.3)] active:before:border-r-[#ffce37] active:after:border-r-[#f89400]"
            >
                <x-official.sprite class="block size-4" at="-489px -612px" retina="-398px -508px" />
                <span class="pl-1.5">{{ __('Web') }}</span>
            </a>

            <button type="button" onclick="reloadClient()" class="{{ $square }} rounded-l-[5px]" aria-label="{{ __('Reload client') }}" title="{{ __('Reload client') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
            </button>

            <button
                type="button"
                onclick="toggleFullscreen()"
                class="{{ $square }} rounded-r-[5px]"
                x-bind:aria-pressed="fullscreen"
                aria-label="{{ __('Toggle fullscreen') }}"
                title="{{ __('Toggle fullscreen') }}"
            >
                <span
                    class="official-sprite block h-3.5 w-[15px] [--sprite:-507px_-612px] [--sprite-2x:-415px_-508px]"
                    x-bind:class="fullscreen ? '[--sprite:-524px_-612px]! [--sprite-2x:-431px_-508px]!' : ''"
                    aria-hidden="true"
                ></span>
            </button>

            <span class="{{ $yellow }} ml-1 box-border flex h-[30px] cursor-default items-center gap-1.5 rounded-[5px] px-2 py-0 leading-4 shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#ffea00] hover:bg-[#ffb900] active:translate-y-0 active:border-[#ffea00] active:bg-[#ffb900] [&_svg]:size-4">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                </svg>
                <span id="online-count"></span>
                <span class="sr-only">{{ __('online') }}</span>
            </span>
        </nav>
    @endif

    <div class="absolute inset-0">
        <iframe id="nitro" src="{{ $nitroUrl }}"
            allow="fullscreen; autoplay; clipboard-read; clipboard-write; screen-wake-lock; web-share"
            class="m-0 block size-full overflow-hidden rounded-none border-0 p-0"></iframe>
    </div>
</main>

<iframe data-website-frame hidden title="{{ setting('hotel_name') }}"
    class="fixed inset-0 z-20 m-0 h-full w-full border-none p-0"></iframe>

<a data-return-to-hotel hidden href="{{ route('nitro-client') }}"
    class="font-ubuntu fixed right-[calc(1.5rem+40px)] bottom-6 z-30 box-border flex h-[40px] items-center rounded-l-[5px] border-2 border-r border-solid border-[#ffea00] bg-[#ffb900] px-4 text-sm leading-none text-black uppercase drop-shadow-[-1px_4px_0_rgba(0,0,0,0.3)] before:absolute before:-top-0.5 before:-right-[41px] before:block before:border-[20px] before:border-solid before:border-transparent before:border-l-[#ffea00] before:content-[''] after:absolute after:top-0 after:-right-9 after:block after:border-[18px] after:border-solid after:border-transparent after:border-l-[#ffb900] after:content-[''] hover:border-[#fffd70] hover:bg-[#ffd400] hover:text-black hover:before:border-l-[#fffd70] hover:after:border-l-[#ffd400] active:translate-y-0.5 active:drop-shadow-[-1px_2px_0_rgba(0,0,0,0.3)]">
    <span class="relative pr-[27px]">
        {{ __('Return to :hotel', ['hotel' => setting('hotel_name')]) }}
        <x-official.sprite class="absolute top-1/2 right-0 -mt-[13px] block h-[26px] w-[21px]" at="-1188px -1084px" retina="-232px -461px" />
    </span>
</a>

{{-- atom.js shows this overlay with an inline style when the client disconnects. --}}
<div id="disconnected" class="hidden h-screen w-full">
    <div class="absolute h-full w-full bg-black/50"></div>

    <div class="relative flex h-full w-full flex-col items-center justify-center gap-4">
        <h2 class="text-2xl text-white">
            {{ __('Whoops! It seems like you have been disconnected...') }}
        </h2>

        <div class="flex gap-x-4">
            <button
                class="py-2 px-4 text-white rounded bg-[#eeb425] hover:bg-[#e3aa1e] border-2 border-[#cf9d15] transition ease-in-out"
                onclick="reloadClient()">
                {{ __('Reload client') }}
            </button>

            <a data-turbolinks="false" href="{{ route('me.show') }}">
                <x-form.secondary-button>
                    {{ __('Back to website') }}
                </x-form.secondary-button>
            </a>
        </div>
    </div>
</div>

<script>
    function toggleFullscreen() {
        if (document.fullscreenElement) {
            document.exitFullscreen();

            return;
        }

        document.documentElement.requestFullscreen();
    }

    function reloadClient() {
        window.location.href = window.location;
    }

    window.addEventListener('DOMContentLoaded', () => {
        const onlineCount = document.getElementById('online-count');

        if (!onlineCount) {
            return;
        }

        function getOnlineUserCount() {
            fetch('{{ route('api.online-count') }}')
                .then(function(response) {
                    return response.json();
                })
                .then(function(response) {
                    onlineCount.innerHTML = response.data.onlineCount;
                });
        }

        getOnlineUserCount();

        setInterval(function() {
            getOnlineUserCount();
        }, 15000);
    });
</script>

<script src="{{ asset('assets/js/atom.js') }}"></script>
<x-web-app.install-prompt placement="game" />
</body>

</html>
