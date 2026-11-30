@props(['tickets'])

<x-official.box :title="__('Open tickets')">
    @if ($tickets->isEmpty())
        <p class="m-0 leading-[1.4]">{{ __('You currently have no open tickets.') }}</p>
    @else
        <ul class="m-0 list-none p-0">
            @foreach ($tickets as $openTicket)
                <li class="border-b border-[#0e3955] py-1.5 first:pt-0 last:border-b-0">
                    <a href="{{ route('help-center.ticket.show', $openTicket) }}" class="block truncate text-white hover:text-white hover:underline">
                        {{ $openTicket->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <x-official.help.button color="green" :href="route('help-center.ticket.create')" class="w-full">
        {{ __('Create a ticket') }}
    </x-official.help.button>

    @can('viewAny', \App\Models\Help\WebsiteHelpCenterTicket::class)
        <a href="{{ route('help-center.ticket.index') }}" class="block text-center text-white hover:text-white hover:underline">
            {{ __('All support tickets') }}
        </a>
    @endcan
</x-official.box>
