@props(['title' => null, 'locked' => false, 'forgot' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="official">
    <head>
        <meta charset="utf-8">
        <x-web-app.head />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <x-seo-meta />

        <link rel="icon" type="image/gif" sizes="18x17" href="{{ asset('assets/images/home_icon.gif') }}">
        <link rel="preload" href="{{ asset('assets/official/fonts/UbuntuRegular-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="{{ asset('assets/official/fonts/UbuntuCondensed-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

        @livewireStyles
        @livewireScriptConfig
        @vite(['resources/themes/official/css/app.css', 'resources/themes/official/js/app.js'], 'build/official')
        <x-turnstile.scripts />
    </head>
    <body class="official-page font-ubuntu antialiased bg-[#0c3a65] text-base leading-[1.4] text-[#7ecaee] [font-synthesis:weight_style]">
        <div class="flex min-h-screen min-w-[320px] flex-col">
            <div class="w-full flex-[1_0_auto] overflow-hidden bg-[linear-gradient(135deg,#15507c,#0c3a65)] bg-fixed bg-no-repeat">
                <x-messages.flash-messages />

                @isset($header)
                    {{ $header }}
                @else
                    <x-official.header-small :locked="$locked" />
                @endisset

                <x-official.tabs />

                @isset($hero)
                    {{ $hero }}
                @endisset

                <main class="relative mx-auto my-6 max-w-[1200px] px-3">
                    @if ($locked || $forgot)
                        <div class="pointer-events-none select-none blur-[3px]" aria-hidden="true">
                            <div class="mb-6 h-10 w-72 max-w-full rounded-[3px] bg-white/25"></div>
                            <div class="min-[959px]:flex min-[959px]:gap-6">
                                <div class="grid flex-1 gap-4">
                                    <div class="h-48 rounded-[3px] bg-[#0b6395]"></div>
                                    <div class="h-24 rounded-[3px] bg-[#0b6395]/80"></div>
                                    <div class="h-24 rounded-[3px] bg-[#0b6395]/60"></div>
                                </div>
                                <div class="mt-4 grid gap-4 min-[959px]:mt-0 min-[959px]:w-[304px]">
                                    <div class="h-36 rounded-[3px] bg-[#0b6395]"></div>
                                    <div class="h-36 rounded-[3px] bg-[#0b6395]/70"></div>
                                </div>
                            </div>
                        </div>
                    @else
                        @if ($title)
                            <x-official.heading>{{ $title }}</x-official.heading>
                        @endif

                        {{ $slot }}
                    @endif
                </main>
            </div>

            <x-official.footer />
        </div>

        @guest
            <x-official.login-modal :locked="$locked" />
            <x-official.forgot-modal :locked="$forgot" />
        @endguest

        <x-fancybox-assets />

        @if (setting('google_recaptcha_enabled'))
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @endif

        @stack('javascript')

        @stack('scripts')
        <x-web-app.install-prompt />
    </body>
</html>
