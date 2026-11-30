@props(['title', 'action', 'button', 'intro' => null, 'back' => false])

<h1 class="font-ubuntu-condensed m-0 mb-3 text-4xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
    {{ $title }}
</h1>

<div class="min-[959px]:grid min-[959px]:grid-cols-[minmax(0,1fr)_353px] min-[959px]:items-start min-[959px]:gap-6">
    <section class="mb-6 min-w-0">
        @if ($intro)
            <p class="m-0 mb-3 max-w-[560px] leading-[1.4]">{{ $intro }}</p>
        @endif

        <form method="POST" action="{{ $action }}" class="m-0 block max-w-[400px]">
            @csrf

            {{ $slot }}

            <div class="mt-9 flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                @if ($back)
                    <a
                        href="{{ route('login') }}"
                        x-data
                        x-on:click.prevent="$dispatch('open-modal', 'official-login')"
                        class="px-3 text-white hover:text-white hover:underline"
                    >
                        {{ __('Back to login') }}
                    </a>
                @endif

                <x-form.primary-button classes="ml-auto w-auto!">
                    {{ $button }}
                </x-form.primary-button>
            </div>
        </form>
    </section>

    {{ $aside ?? '' }}
</div>
