<x-app-layout>
    @push('title', __('All tickets'))

    <x-official.help.columns>
        <x-official.help.heading>{{ __('All tickets') }}</x-official.help.heading>

        @if ($tickets->isEmpty())
            <div class="flex flex-col items-center justify-center gap-4 py-10 text-center min-[532px]:flex-row min-[532px]:text-left">
                <div>
                    <p class="m-0 text-lg leading-[1.4]">{{ __('No tickets available') }}</p>

                    <p class="m-0 mt-1 leading-[1.4]">{{ __('Something wrong? Our staff are happy to help.') }}</p>

                    <x-official.help.button color="green" :href="route('help-center.ticket.create')" class="mt-4">
                        {{ __('Create a ticket') }}
                    </x-official.help.button>
                </div>

                <x-official.figure
                    :look="auth()->user()->look"
                    wave
                    query="direction=4&head_direction=4"
                    class="order-first h-[110px] w-16 shrink-0 object-none min-[532px]:order-last"
                />
            </div>
        @else
            <ul class="m-0 list-none border-t border-[#0e3955] p-0">
                @foreach ($tickets as $ticket)
                    <li class="flex items-center gap-3 border-b border-[#0e3955] py-3">
                        @if ($ticket->user)
                            <x-official.figure :look="$ticket->user->look" query="headonly=1&direction=2&head_direction=2" class="-my-2 hidden h-[62px] w-[54px] shrink-0 object-none min-[532px]:block" />
                        @endif

                        <div class="min-w-0 flex-1">
                            <a href="{{ route('help-center.ticket.show', $ticket) }}" class="block truncate text-white hover:text-white hover:underline">
                                {{ $ticket->title }}
                            </a>

                            <p class="m-0 text-sm leading-[1.4]">
                                <x-official.help.ticket-status :open="$ticket->open" class="mr-2" />
                                <span>{{ collect([
                                    $ticket->created_at ? \Illuminate\Support\Carbon::parse($ticket->created_at)->isoFormat('LL') : null,
                                    $ticket->user?->username,
                                ])->filter()->implode(' · ') }}</span>
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-col gap-1 text-sm min-[532px]:flex-row min-[532px]:gap-4">
                            <a href="{{ route('help-center.ticket.show', $ticket) }}" class="text-white hover:text-white hover:underline">{{ __('View') }}</a>

                            <a href="{{ route('help-center.ticket.edit', $ticket) }}" class="text-white hover:text-white hover:underline">{{ __('Edit') }}</a>

                            @if (hasPermission('delete_website_tickets'))
                                <form
                                    action="{{ route('help-center.ticket.destroy', $ticket) }}"
                                    method="POST"
                                    class="m-0"
                                    x-data
                                    x-on:submit="if (! confirm(@js(__('Delete this support ticket and its replies?')))) $event.preventDefault()"
                                >
                                    @method('DELETE')
                                    @csrf

                                    <button type="submit" class="cursor-pointer border-0 bg-transparent p-0 text-sm font-normal text-[#ff7aa8] hover:underline">
                                        {{ __('Delete') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($tickets->hasPages())
                <nav class="mt-6 flex items-center justify-center gap-4" aria-label="{{ __('Pages') }}">
                    @if ($tickets->onFirstPage())
                        <x-official.help.button type="button" small disabled>{{ __('Previous') }}</x-official.help.button>
                    @else
                        <x-official.help.button :href="$tickets->previousPageUrl()" small>{{ __('Previous') }}</x-official.help.button>
                    @endif

                    <span class="text-white">{{ $tickets->currentPage() }} / {{ $tickets->lastPage() }}</span>

                    @if ($tickets->hasMorePages())
                        <x-official.help.button :href="$tickets->nextPageUrl()" small>{{ __('Next') }}</x-official.help.button>
                    @else
                        <x-official.help.button type="button" small disabled>{{ __('Next') }}</x-official.help.button>
                    @endif
                </nav>
            @endif
        @endif

        <x-slot:aside>
            <x-official.box :title="__('How tickets work')">
                <p class="m-0 leading-[1.4]">
                    {{ __('Send a ticket when you need help from staff. You can follow the answers here, reply, and close the ticket when your problem is solved.') }}
                </p>

                <x-official.help.button color="green" :href="route('help-center.ticket.create')" class="w-full">
                    {{ __('Create a ticket') }}
                </x-official.help.button>

                <a href="{{ route('help-center.index') }}" class="block text-center text-white hover:text-white hover:underline">
                    {{ __('Back to the help center') }}
                </a>
            </x-official.box>
        </x-slot:aside>
    </x-official.help.columns>
</x-app-layout>
