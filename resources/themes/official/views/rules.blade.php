@php
    $hotel = setting('hotel_name');
@endphp

<x-app-layout>
    @push('title', __('Rules'))

    <x-official.help.columns>
        <x-official.help.heading>{{ __('The :hotel Way', ['hotel' => $hotel]) }}</x-official.help.heading>

        <p class="m-0 leading-[1.4]">
            {{ __('The :hotel Way is our code of conduct. It keeps the hotel safe, fair and fun for everyone. By playing in :hotel, you agree to follow these rules.', ['hotel' => $hotel]) }}
        </p>

        <p class="m-0 mt-3 leading-[1.4] font-bold text-white">{{ __('In a nutshell') }}</p>

        <p class="m-0 mt-1 leading-[1.4] italic">
            {{ __('Be kind, play fair and keep your personal details to yourself. Read the full rules below so you know what is and is not allowed in the hotel.') }}
        </p>

        @forelse ($categories as $category)
            <section class="mt-6 overflow-hidden rounded-[3px] bg-[#0b6395] shadow-[3px_3px_0_rgba(0,0,0,0.3)]">
                <header class="bg-[#0e3955] px-3 py-2.5 min-[532px]:px-6">
                    <h2 class="font-ubuntu-condensed m-0 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                        {{ $category->name }}
                    </h2>

                    @if ($category->description)
                        <p class="m-0 text-sm leading-[1.4] text-[#7ecaee]">{{ $category->description }}</p>
                    @endif
                </header>

                <ul class="m-0 list-none px-3 py-1.5 min-[532px]:px-6">
                    @foreach ($category->rules as $rule)
                        <li class="border-b border-solid border-[#0e3955]/60 py-2.5 leading-[1.4] text-white last:border-b-0">
                            {{ $rule->rule }}
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <p class="m-0 mt-6 leading-[1.4]">{{ __('The hotel rules have not been written yet.') }}</p>
        @endforelse

        <x-official.help.divider />

        <div class="font-ubuntu-condensed rounded-[3px] bg-[#001726] px-6 py-4 text-xl leading-[1.25] text-white uppercase">
            {{ __('Rules can change without notice. Breaking them can lead to a warning, a mute or a ban. Questions about the :hotel Way? Ask a member of staff.', ['hotel' => $hotel]) }}
        </div>

        <x-slot:aside>
            <x-official.box :title="__('Need help?')">
                <p class="m-0 leading-[1.4]">
                    {{ __('Seen someone break the rules, or stuck with a problem? Visit the help center or send our staff a ticket.') }}
                </p>

                <a href="{{ route('help-center.index') }}" class="text-white hover:text-white hover:underline">
                    {{ __('Go to the help center') }}
                </a>
            </x-official.box>

            <x-official.box :title="__('Stay safe')">
                <p class="m-0 leading-[1.4]">
                    {{ __('Never share your password, your real name, your address or your phone number. Staff will never ask for your password.') }}
                </p>
            </x-official.box>
        </x-slot:aside>
    </x-official.help.columns>
</x-app-layout>
