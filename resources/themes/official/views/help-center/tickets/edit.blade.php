<x-app-layout>
    @push('title', __('Edit your ticket'))

    <x-official.help.columns>
        <x-official.help.heading>{{ __('Edit your ticket') }}</x-official.help.heading>

        <p class="m-0 mb-6 leading-[1.4]">
            {{ __('Change the details of your ticket below. Our staff will see the new version.') }}
        </p>

        <x-official.help.ticket-form :categories="$categories" :ticket="$ticket" />

        <x-slot:aside>
            <x-official.help.tips />

            <x-official.help.open-tickets :tickets="$openTickets" />
        </x-slot:aside>
    </x-official.help.columns>
</x-app-layout>
