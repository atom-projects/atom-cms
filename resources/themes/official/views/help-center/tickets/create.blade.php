<x-app-layout>
    @push('title', __('Create a ticket'))

    <x-official.help.columns>
        <x-official.help.heading>{{ __('Create a ticket') }}</x-official.help.heading>

        <p class="m-0 mb-6 leading-[1.4]">
            {{ __('Tell our staff what happened. The more details you give, the faster we can help you.') }}
        </p>

        <x-official.help.ticket-form :categories="$categories" />

        <x-slot:aside>
            <x-official.help.tips />

            <x-official.help.open-tickets :tickets="$openTickets" />
        </x-slot:aside>
    </x-official.help.columns>
</x-app-layout>
