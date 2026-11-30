@php
    $mine = fn ($author): bool => $author !== null && $author->id === auth()->id();
@endphp

<x-app-layout>
    @push('title', $ticket->title)

    <x-official.help.columns>
        <x-official.help.heading class="mb-[0.3em]!">{{ $ticket->title }}</x-official.help.heading>

        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm leading-[1.4]">
            <x-official.help.ticket-status :open="$ticket->open" />

            @if ($ticket->category)
                <span>{{ $ticket->category->name }}</span>
            @endif

            @if ($ticket->created_at)
                <span>{{ __('Opened :date', ['date' => \Illuminate\Support\Carbon::parse($ticket->created_at)->isoFormat('LLL')]) }}</span>
            @endif

            @if ($ticket->user && ! $mine($ticket->user))
                <span>{{ __('by :name', ['name' => $ticket->user->username]) }}</span>
            @endif
        </div>

        <div class="mt-4 flex flex-wrap gap-3">
            <form action="{{ route('help-center.ticket.toggle-status', $ticket) }}" method="POST" class="m-0">
                @method('PUT')
                @csrf

                <x-official.help.button :color="$ticket->open ? 'yellow' : 'green'" small>
                    {{ $ticket->open ? __('Close ticket') : __('Re-open ticket') }}
                </x-official.help.button>
            </form>

            @can('update', $ticket)
                <x-official.help.button :href="route('help-center.ticket.edit', $ticket)" small>
                    {{ __('Edit ticket') }}
                </x-official.help.button>
            @endcan

            @can('delete', $ticket)
                <form
                    action="{{ route('help-center.ticket.destroy', $ticket) }}"
                    method="POST"
                    class="m-0"
                    x-data
                    x-on:submit="if (! confirm(@js(__('Delete this support ticket and its replies?')))) $event.preventDefault()"
                >
                    @method('DELETE')
                    @csrf

                    <x-official.help.button color="red" small>
                        {{ __('Delete ticket') }}
                    </x-official.help.button>
                </form>
            @endcan
        </div>

        <x-official.help.divider />

        <div class="grid gap-5">
            <x-official.help.ticket-message :author="$ticket->user" :content="$ticket->content" :created-at="$ticket->created_at" :mine="$mine($ticket->user)" />

            @foreach ($ticket->replies->sortBy('created_at') as $reply)
                <x-official.help.ticket-message :author="$reply->user" :content="$reply->content" :created-at="$reply->created_at" :mine="$mine($reply->user)">
                    @can('delete', $reply)
                        <x-slot:actions>
                            <form
                                action="{{ route('help-center.ticket.reply.destroy', $reply) }}"
                                method="POST"
                                class="m-0"
                                x-data
                                x-on:submit="if (! confirm(@js(__('Delete this reply?')))) $event.preventDefault()"
                            >
                                @method('DELETE')
                                @csrf

                                <button type="submit" class="cursor-pointer border-0 bg-transparent p-0 text-xs font-normal text-[#b00049] underline">
                                    {{ __('Delete reply') }}
                                </button>
                            </form>
                        </x-slot:actions>
                    @endcan
                </x-official.help.ticket-message>
            @endforeach

            @if ($ticket->replies->isEmpty())
                <p class="m-0 text-center text-sm leading-[1.4]">
                    {{ __('No replies yet. Our staff will answer here as soon as they can.') }}
                </p>
            @endif
        </div>

        <x-official.help.divider />

        @if ($ticket->open)
            <form action="{{ route('help-center.ticket.reply.store', $ticket) }}" method="POST" class="m-0 block">
                @csrf

                <h2 class="font-ubuntu-condensed m-0 mb-3 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                    {{ __('Your reply') }}
                </h2>

                <div class="overflow-hidden rounded-[5px] border-[3px] border-[#275d8e] [&>div]:mt-0">
                    <x-form.wysiwyg-editor :content="old('content')" />
                </div>

                <div class="mt-6 flex justify-end">
                    <x-official.help.button color="green">
                        {{ __('Send reply') }}
                    </x-official.help.button>
                </div>
            </form>
        @else
            <div class="rounded-[3px] bg-[#103960] p-3 text-center leading-[1.4]">
                {{ __('This ticket is closed. Re-open it if you still need help.') }}
            </div>
        @endif

        <x-slot:aside>
            <x-official.help.open-tickets :tickets="$openTickets" />
        </x-slot:aside>
    </x-official.help.columns>
</x-app-layout>
