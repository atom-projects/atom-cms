@props(['user'])

@php
    $currencies = [
        ['credits', __('Credits'), $user->credits],
        ['duckets', __('Duckets'), $user->currency('duckets')],
        ['diamonds', __('Diamonds'), $user->currency('diamonds')],
    ];
@endphp

<section class="relative overflow-hidden rounded-[3px] border-2 border-solid border-[#2685bc] shadow-[3px_3px_0_rgba(0,0,0,0.3)]">
    <x-official.account.room />

    <div class="relative flex flex-col items-center gap-4 p-4 min-[532px]:flex-row min-[532px]:items-end min-[532px]:gap-6 min-[532px]:p-6">
        <a
            href="{{ route('home.show', $user->username) }}"
            class="relative block shrink-0 after:absolute after:bottom-1 after:left-1/2 after:h-4 after:w-16 after:-translate-x-1/2 after:rounded-[50%] after:bg-black/30 after:content-['']"
            title="{{ __('My home') }}"
        >
            <x-official.figure
                class="relative z-10 block h-[220px] w-[128px]"
                :look="$user->look"
                :name="$user->username"
                query="direction=2&head_direction=3&gesture=sml&size=l"
                wave
            />
        </a>

        <div class="min-w-0 flex-1 self-stretch">
            <h1 class="font-ubuntu-condensed m-0 truncate text-4xl leading-[1.2] font-normal text-white [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                {{ __('Hey :username!', ['username' => $user->username]) }}
            </h1>

            <p class="m-0 mt-1 truncate leading-[1.4] text-[#cfe8f5] italic">
                {{ $user->motto ?: __('No motto yet') }}
            </p>

            <ul class="m-0 mt-4 flex list-none flex-wrap gap-2 p-0">
                @foreach ($currencies as [$name, $label, $amount])
                    <li class="flex items-center gap-1.5 rounded-full bg-black/40 py-1 pr-3 pl-1.5 text-sm leading-[1.4] text-white" title="{{ $label }}">
                        <img class="[image-rendering:pixelated]" src="{{ asset('assets/images/icons/currency/' . $name . '.png') }}" alt="">
                        {{ number_format((int) $amount) }}
                        <span class="sr-only">{{ $label }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-5 flex flex-wrap gap-3">
                <a
                    href="{{ route('nitro-client') }}"
                    target="hotel-client"
                    class="inline-flex items-center justify-center rounded-[5px] border-2 border-solid border-[#8eda55] bg-[#00813e] px-6 py-3 text-xl leading-[1.2] text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#b9f373] hover:bg-[#00ab54] hover:text-white active:translate-y-0.5 active:border-[#5abb37] active:bg-[#006743] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)]"
                >
                    {{ __('Enter :hotel', ['hotel' => setting('hotel_name')]) }}
                </a>

                @if (config('habbo.client.air_enabled'))
                    <a
                        href="{{ route('air-client') }}"
                        title="{{ __('Open AIR client') }}"
                        class="inline-flex min-h-0 items-center justify-center rounded-[5px] border-2 border-solid border-[#ffea00] bg-[#ffb900] px-5 py-3 text-base leading-[1.2] font-normal text-black uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#fffd70] hover:bg-[#ffd400] hover:text-black! active:translate-y-0.5 active:border-[#ffce37] active:bg-[#f89400] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)]"
                    >
                        {{ __('Play in app') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
