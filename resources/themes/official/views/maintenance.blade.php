@inject('onlineUsers', 'App\Services\User\UserApiService')

@php
    $loginErrors = collect($errors->all())->merge($errors->getBag('login')->all())->unique()->values();
    $pager = 'rounded-[3px] border-2 border-solid border-[#2a9cde] bg-[#0f7dbc] px-4 py-1.5 text-white uppercase hover:bg-[#2a9cde] hover:text-white';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="official">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ setting('hotel_name') }} - {{ __('Maintenance') }}</title>

        <link rel="icon" type="image/gif" sizes="18x17" href="{{ asset('assets/images/home_icon.gif') }}">
        <link rel="preload" href="{{ asset('assets/official/fonts/UbuntuRegular-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="{{ asset('assets/official/fonts/UbuntuCondensed-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

        @livewireStyles
        @livewireScriptConfig
        @vite(['resources/themes/' . setting('theme') . '/css/app.css', 'resources/themes/' . setting('theme') . '/js/app.js'], 'build')
    </head>
    <body class="official-page font-ubuntu antialiased bg-[#0c3a65] text-base leading-[1.4] text-[#7ecaee] [font-synthesis:weight_style]">
        <div class="flex min-h-screen min-w-[320px] flex-col">
            <div class="w-full flex-[1_0_auto] overflow-hidden bg-[linear-gradient(135deg,#15507c,#0c3a65)] bg-fixed bg-no-repeat">
                <x-messages.flash-messages />

                <header class="block bg-[#069]">
                    <div class="mx-auto flex min-h-[70px] max-w-[1200px] items-center px-3 min-[767px]:py-1.5">
                        <span class="flex h-[46px] items-center min-[767px]:h-[73px]">
                            <img src="{{ config('atom.official_logo') ?: setting('cms_logo') }}" alt="{{ setting('hotel_name') }}" class="max-h-[46px] [image-rendering:pixelated] min-[767px]:max-h-[74px]">
                        </span>

                        @guest
                            <button
                                type="button"
                                x-data
                                x-on:click="$dispatch('open-modal', 'official-staff-login')"
                                class="font-ubuntu-condensed ml-auto inline-block min-h-0 cursor-pointer rounded-[3px] border-2 border-solid border-[#267b91] bg-[#02353c] px-3 py-[5px] text-base leading-[1.4] font-normal text-white uppercase shadow-[0_1px_0_2px_rgba(0,0,0,0.3)]"
                            >
                                <span class="relative pl-[23px] leading-[22px]">
                                    <x-official.sprite class="absolute top-1/2 left-0 -mt-[8.5px] block size-[17px]" at="-451px -612px" retina="-362px -508px" />
                                    {{ __('Staff login') }}
                                </span>
                            </button>
                        @endguest
                    </div>
                </header>

                <main class="relative mx-auto my-6 max-w-[1200px] px-3">
                    <x-official.front.status :image="asset('assets/images/maintenance/fireman.png')" :title="__('Maintenance break!')">
                        <div class="mx-auto max-w-[600px] leading-[1.4] [&_a]:text-white! [&>:last-child]:mb-0">
                            {!! \Stevebauman\Purify\Facades\Purify::clean(setting('maintenance_message')) !!}
                        </div>
                    </x-official.front.status>

                    @if ($tasks->isNotEmpty())
                        <section class="mx-auto mb-6 max-w-[600px]">
                            <h2 class="font-ubuntu-condensed m-0 mb-3 text-xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                                {{ __('What we are working on') }}
                            </h2>

                            <ul class="m-0 list-none p-0">
                                @foreach ($tasks as $task)
                                    <li class="flex items-center gap-3 border-0 border-b border-solid border-[#0e3955] py-3 last:border-b-0">
                                        <span class="flex size-[54px] shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#103960]">
                                            @if ($task->user)
                                                <x-official.figure :look="$task->user->look" query="direction=3&head_direction=3&gesture=sml&headonly=1" />
                                            @else
                                                <x-official.sprite class="block size-4" at="-489px -612px" retina="-398px -508px" />
                                            @endif
                                        </span>

                                        <span class="min-w-0 flex-1">
                                            <span class="block text-white [overflow-wrap:anywhere]">{{ $task->task }}</span>

                                            @if ($task->user)
                                                <span class="block text-sm">{{ __('By: :user', ['user' => $task->user->username]) }}</span>
                                            @endif
                                        </span>

                                        <span @class([
                                            'shrink-0 rounded-[3px] px-2 py-0.5 text-sm',
                                            'bg-[#00813e] text-white' => $task->completed,
                                            'bg-[#ffb900] text-black' => ! $task->completed,
                                        ])>
                                            {{ $task->completed ? __('Completed') : __('In progress') }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>

                            @if ($tasks->hasPages())
                                <nav class="mt-3 flex justify-between" aria-label="{{ __('Pagination') }}">
                                    @unless ($tasks->onFirstPage())
                                        <a href="{{ $tasks->previousPageUrl() }}" class="{{ $pager }}">{{ __('Previous') }}</a>
                                    @endunless

                                    @if ($tasks->hasMorePages())
                                        <a href="{{ $tasks->nextPageUrl() }}" class="{{ $pager }} ml-auto">{{ __('Next') }}</a>
                                    @endif
                                </nav>
                            @endif
                        </section>
                    @endif
                </main>
            </div>

            <x-official.footer />
        </div>

        @guest
            <x-official.modal name="official-staff-login" :title="__('Staff login')">
                <div class="mx-auto max-w-[280px] pb-1.5">
                    <p class="m-0 mb-3 text-center leading-[1.4]">
                        {{ __('Players online: :online', ['online' => $onlineUsers->onlineUserCount()]) }}
                    </p>

                    @if ($loginErrors->isNotEmpty())
                        <ul role="alert" class="m-0 mb-3 list-none rounded-[3px] bg-[#b00049] p-3 text-white">
                            @foreach ($loginErrors as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <x-official.login-fields />

                    <a href="{{ route('forgot.password.get') }}" class="mx-auto my-[5px] block text-center text-sm text-white hover:text-white">
                        {{ __("I've forgotten my password") }}
                    </a>
                </div>
            </x-official.modal>

            @if ($loginErrors->isNotEmpty())
                <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'official-staff-login'))"></div>
            @endif
        @endguest

        @if (setting('google_recaptcha_enabled'))
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @endif

        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" defer></script>
    </body>
</html>
